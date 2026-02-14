<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IncidenciasSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener usuario ciudadano (cualquiera)
        $ciudadano = DB::table('users')->where('rol', 'ciudadano')->first();
        
        if (!$ciudadano) {
            $this->command->warn('❌ No se encontró el usuario ciudadano. Ejecute UserSeeder primero:');
            $this->command->warn('   php artisan db:seed --class=UserSeeder');
            return;
        }

        // Obtener tipo de incidencia (Robo/Hurto)
        $tipoRobo = DB::table('tipos_incidencias')->where('nombre', 'Robo / Hurto')->first();
        
        if (!$tipoRobo) {
            $this->command->warn('❌ No se encontró el tipo de incidencia. Ejecute TiposIncidenciasSeeder primero:');
            $this->command->warn('   php artisan db:seed --class=TiposIncidenciasSeeder');
            return;
        }

        // Obtener una unidad disponible
        $unidad = DB::table('unidades')->where('disponible', true)->first();
        
        if (!$unidad) {
            $this->command->warn('❌ No se encontró unidad disponible. Ejecute UnidadesSeeder primero:');
            $this->command->warn('   php artisan db:seed --class=UnidadesSeeder');
            return;
        }

        // Obtener usuario control municipal para registrar asignación
        $controlMunicipal = DB::table('users')->where('rol', 'control_municipal')->first();

        // Coordenadas de Chiclayo
        $latitud = -6.7731;
        $longitud = -79.8409;

        // Crear incidencia de prueba 1 (pendiente - sin asignar)
        $incidenciaId1 = DB::table('incidencias')->insertGetId([
            'codigo_incidencia' => 'INC-' . date('Ymd') . '-001',
            'usuario_id' => $ciudadano->id,
            'tipo_incidencia_id' => $tipoRobo->id,
            'estado' => 'pendiente',
            'descripcion' => 'Se reporta un intento de robo en la zona. Un sujeto en motocicleta intentó arrebatar el celular a un transeúnte cerca de la Plaza de Armas.',
            'latitud' => $latitud,
            'longitud' => $longitud,
            'precision_gps' => 'alta',
            'fecha_registro' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Crear incidencia de prueba 2 (asignada - para serenazgo)
        $incidenciaId2 = DB::table('incidencias')->insertGetId([
            'codigo_incidencia' => 'INC-' . date('Ymd') . '-002',
            'usuario_id' => $ciudadano->id,
            'tipo_incidencia_id' => $tipoRobo->id,
            'estado' => 'asignado',
            'descripcion' => 'Reporte de actividad sospechosa en la zona del mercado. Se requiere verificación de serenazgo.',
            'latitud' => -6.7715,
            'longitud' => -79.8390,
            'precision_gps' => 'media',
            'fecha_registro' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Crear incidencia de prueba 3 (en_proceso - para serenazgo)
        $incidenciaId3 = DB::table('incidencias')->insertGetId([
            'codigo_incidencia' => 'INC-' . date('Ymd') . '-003',
            'usuario_id' => $ciudadano->id,
            'tipo_incidencia_id' => $tipoRobo->id,
            'estado' => 'en_proceso',
            'descripcion' => 'Ruido excesivo en la vía pública. Vecinos reportan música alta en horario nocturno.',
            'latitud' => -6.7750,
            'longitud' => -79.8420,
            'precision_gps' => 'alta',
            'fecha_registro' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Crear asignaciones para las incidencias 2 y 3
        if ($controlMunicipal) {
            // Asignar incidencia 2 a una unidad
            DB::table('asignaciones')->insert([
                'incidencia_id' => $incidenciaId2,
                'unidad_id' => $unidad->id,
                'usuario_registro_id' => $controlMunicipal->id,
                'mensaje' => 'Se requiere verificación inmediata en la zona reportada.',
                'fecha_asignacion' => now(),
                'hora_asignacion' => now(),
                'estado_actual' => 'asignado',
                'linea_tiempo' => json_encode([
                    'registro' => now()->toISOString(),
                    'asignacion' => now()->toISOString(),
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Asignar incidencia 3 a otra unidad si existe
            $unidad2 = DB::table('unidades')->where('id', '!=', $unidad->id)->where('disponible', true)->first();
            if ($unidad2) {
                DB::table('asignaciones')->insert([
                    'incidencia_id' => $incidenciaId3,
                    'unidad_id' => $unidad2->id,
                    'usuario_registro_id' => $controlMunicipal->id,
                    'mensaje' => 'Verificación de ruido en zona residencial.',
                    'fecha_asignacion' => now(),
                    'hora_asignacion' => now(),
                    'estado_actual' => 'en_proceso',
                    'linea_tiempo' => json_encode([
                        'registro' => now()->toISOString(),
                        'asignacion' => now()->toISOString(),
                        'inicio_atencion' => now()->toISOString(),
                    ]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                // Marcar unidad 2 como no disponible
                DB::table('unidades')->where('id', $unidad2->id)->update(['disponible' => false]);
            }
            
            // Marcar unidad 1 como no disponible
            DB::table('unidades')->where('id', $unidad->id)->update(['disponible' => false]);
        }

        $this->command->info('');
        $this->command->info('✅ Incidencias de prueba creadas exitosamente:');
        $this->command->info('   📋 INC-' . date('Ymd') . '-001 - Estado: Pendiente (sin asignar)');
        $this->command->info('   📋 INC-' . date('Ymd') . '-002 - Estado: Asignado (para serenazgo)');
        $this->command->info('   📋 INC-' . date('Ymd') . '-003 - Estado: En Proceso (para serenazgo)');
        $this->command->info('');
        $this->command->info('🔑 Credenciales de prueba:');
        $this->command->info('   👤 Ciudadano: ' . $ciudadano->email);
        $this->command->info('   🖥️ Control Municipal: ' . ($controlMunicipal ? $controlMunicipal->email : 'N/A'));
    }
}
