<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SerenazgoTestSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creando datos de prueba para dashboard de Serenazgo...');

        // Limpiar datos de prueba anteriores
        DB::table('asignaciones')->whereIn('incidencia_id', function ($query) {
            $query->select('id')->from('incidencias')->where('codigo_incidencia', 'like', 'SRNZ-TEST-%');
        })->delete();
        DB::table('incidencias')->where('codigo_incidencia', 'like', 'SRNZ-TEST-%')->delete();

        // Obtener datos existentes
        $ciudadano = DB::table('users')->where('rol', 'ciudadano')->first();
        $controlMunicipal = DB::table('users')->where('rol', 'control_municipal')->first();
        $serenazgo = DB::table('users')->where('rol', 'serenazgo')->first();
        $unidad = DB::table('unidades')->first();
        $tipoHurto = DB::table('tipos_incidencias')->where('nombre', 'Hurto')->first();
        $tipoRobo = DB::table('tipos_incidencias')->where('nombre', 'Robo')->first();
        $tipoDisturbios = DB::table('tipos_incidencias')->where('nombre', 'Disturbios')->first();

        if (!$ciudadano || !$controlMunicipal || !$serenazgo || !$unidad || !$tipoHurto) {
            $this->command->error('❌ Datos insuficientes. Ejecute los seeders básicos primero.');
            return;
        }

        $fecha = now();

        // ════════════════════════════════════════════════════════════════════
        // INCIDENCIA 1 — Pendiente (recién asignada, sin iniciar)
        // ════════════════════════════════════════════════════════════════════
        $incidencia1Id = DB::table('incidencias')->insertGetId([
            'codigo_incidencia' => 'SRNZ-TEST-001',
            'tipo_usuario' => 'ciudadano',
            'codigo_usuario' => 'CIU-' . str_pad($ciudadano->id, 5, '0', STR_PAD_LEFT),
            'usuario_id' => $ciudadano->id,
            'tipo_incidencia_id' => $tipoHurto->id,
            'estado' => 'pendiente',
            'prioridad' => 'media',
            'zona' => 'Centro Histórico',
            'descripcion' => 'Hurto de celular en Plaza de Armas. La unidad debe verificar el área.',
            'latitud' => -6.7731,
            'longitud' => -79.8409,
            'precision_gps' => 'alta',
            'fecha_registro' => $fecha->copy()->subMinutes(45),
            'fecha_asignacion' => $fecha->copy()->subMinutes(15),
            'created_at' => $fecha->copy()->subMinutes(45),
            'updated_at' => $fecha->copy()->subMinutes(15),
        ]);

        // Asignación para incidencia 1
        DB::table('asignaciones')->insert([
            'incidencia_id' => $incidencia1Id,
            'unidad_id' => $unidad->id,
            'usuario_registro_id' => $controlMunicipal->id,
            'mensaje' => 'Asignada unidad ' . $unidad->nombre . ' para investigación de hurto',
            'fecha_asignacion' => $fecha->copy()->subMinutes(15),
            'hora_asignacion' => $fecha->copy()->subMinutes(15),
            'estado_actual' => 'asignado',
            'linea_tiempo' => json_encode([
                'registro' => $fecha->copy()->subMinutes(45)->toISOString(),
                'asignacion' => $fecha->copy()->subMinutes(15)->toISOString(),
            ]),
            'created_at' => $fecha->copy()->subMinutes(15),
            'updated_at' => $fecha->copy()->subMinutes(15),
        ]);

        // ════════════════════════════════════════════════════════════════════
        // INCIDENCIA 2 — En Proceso (iniciada, en atención)
        // ════════════════════════════════════════════════════════════════════
        $incidencia2Id = DB::table('incidencias')->insertGetId([
            'codigo_incidencia' => 'SRNZ-TEST-002',
            'tipo_usuario' => 'ciudadano',
            'codigo_usuario' => 'CIU-' . str_pad($ciudadano->id, 5, '0', STR_PAD_LEFT),
            'usuario_id' => $ciudadano->id,
            'tipo_incidencia_id' => $tipoRobo->id,
            'estado' => 'en_proceso',
            'prioridad' => 'alta',
            'zona' => 'Mercado Modelo',
            'descripcion' => 'Robo con violencia en el mercado. La unidad ya está en el lugar atendiendo.',
            'latitud' => -6.7510,
            'longitud' => -79.8290,
            'precision_gps' => 'media',
            'fecha_registro' => $fecha->copy()->subMinutes(90),
            'fecha_asignacion' => $fecha->copy()->subMinutes(75),
            'fecha_llegada' => $fecha->copy()->subMinutes(45),
            'created_at' => $fecha->copy()->subMinutes(90),
            'updated_at' => $fecha->copy()->subMinutes(45),
        ]);

        // Asignación para incidencia 2
        DB::table('asignaciones')->insert([
            'incidencia_id' => $incidencia2Id,
            'unidad_id' => $unidad->id,
            'usuario_registro_id' => $controlMunicipal->id,
            'mensaje' => 'Robo con violencia - prioridad alta. Unidad en camino.',
            'fecha_asignacion' => $fecha->copy()->subMinutes(75),
            'hora_asignacion' => $fecha->copy()->subMinutes(75),
            'estado_actual' => 'en_proceso',
            'linea_tiempo' => json_encode([
                'registro' => $fecha->copy()->subMinutes(90)->toISOString(),
                'asignacion' => $fecha->copy()->subMinutes(75)->toISOString(),
                'inicio_atencion' => $fecha->copy()->subMinutes(45)->toISOString(),
            ]),
            'created_at' => $fecha->copy()->subMinutes(75),
            'updated_at' => $fecha->copy()->subMinutes(45),
        ]);

        // ════════════════════════════════════════════════════════════════════
        // INCIDENCIA 3 — Cerrado (completado hoy)
        // ════════════════════════════════════════════════════════════════════
        $incidencia3Id = DB::table('incidencias')->insertGetId([
            'codigo_incidencia' => 'SRNZ-TEST-003',
            'tipo_usuario' => 'ciudadano',
            'codigo_usuario' => 'CIU-' . str_pad($ciudadano->id, 5, '0', STR_PAD_LEFT),
            'usuario_id' => $ciudadano->id,
            'tipo_incidencia_id' => $tipoDisturbios->id,
            'estado' => 'cerrado',
            'prioridad' => 'baja',
            'zona' => 'Parque Infantil',
            'descripcion' => 'Disturbios en parque público. Caso resuelto por la unidad.',
            'latitud' => -6.7800,
            'longitud' => -79.8350,
            'precision_gps' => 'alta',
            'fecha_registro' => $fecha->copy()->subHours(3),
            'fecha_asignacion' => $fecha->copy()->subHours(2)->subMinutes(45),
            'fecha_llegada' => $fecha->copy()->subHours(2)->subMinutes(30),
            'fecha_cierre' => $fecha->copy()->subMinutes(30),
            'created_at' => $fecha->copy()->subHours(3),
            'updated_at' => $fecha->copy()->subMinutes(30),
        ]);

        // Asignación para incidencia 3
        DB::table('asignaciones')->insert([
            'incidencia_id' => $incidencia3Id,
            'unidad_id' => $unidad->id,
            'usuario_registro_id' => $controlMunicipal->id,
            'mensaje' => 'Disturbios en parque - intervención completada exitosamente',
            'fecha_asignacion' => $fecha->copy()->subHours(2)->subMinutes(45),
            'hora_asignacion' => $fecha->copy()->subHours(2)->subMinutes(45),
            'estado_actual' => 'finalizado',
            'linea_tiempo' => json_encode([
                'registro' => $fecha->copy()->subHours(3)->toISOString(),
                'asignacion' => $fecha->copy()->subHours(2)->subMinutes(45)->toISOString(),
                'inicio_atencion' => $fecha->copy()->subHours(2)->subMinutes(30)->toISOString(),
                'cierre' => $fecha->copy()->subMinutes(30)->toISOString(),
            ]),
            'created_at' => $fecha->copy()->subHours(2)->subMinutes(45),
            'updated_at' => $fecha->copy()->subMinutes(30),
        ]);

        // ════════════════════════════════════════════════════════════════════
        // INCIDENCIA 4 — Cerrado (de ayer)
        // ════════════════════════════════════════════════════════════════════
        $incidencia4Id = DB::table('incidencias')->insertGetId([
            'codigo_incidencia' => 'SRNZ-TEST-004',
            'tipo_usuario' => 'ciudadano',
            'codigo_usuario' => 'CIU-' . str_pad($ciudadano->id, 5, '0', STR_PAD_LEFT),
            'usuario_id' => $ciudadano->id,
            'tipo_incidencia_id' => $tipoHurto->id,
            'estado' => 'cerrado',
            'prioridad' => 'media',
            'zona' => 'Av. Victor Raúl Haya de la Torre',
            'descripcion' => 'Hurto de bolso en vía pública. Caso cerrado ayer.',
            'latitud' => -6.7750,
            'longitud' => -79.8420,
            'precision_gps' => 'alta',
            'fecha_registro' => $fecha->copy()->subDays(1)->subHours(4),
            'fecha_asignacion' => $fecha->copy()->subDays(1)->subHours(3)->subMinutes(30),
            'fecha_llegada' => $fecha->copy()->subDays(1)->subHours(3),
            'fecha_cierre' => $fecha->copy()->subDays(1)->subMinutes(30),
            'created_at' => $fecha->copy()->subDays(1)->subHours(4),
            'updated_at' => $fecha->copy()->subDays(1)->subMinutes(30),
        ]);

        // Asignación para incidencia 4
        DB::table('asignaciones')->insert([
            'incidencia_id' => $incidencia4Id,
            'unidad_id' => $unidad->id,
            'usuario_registro_id' => $controlMunicipal->id,
            'mensaje' => 'Hurto en vía pública - caso atendido y cerrado',
            'fecha_asignacion' => $fecha->copy()->subDays(1)->subHours(3)->subMinutes(30),
            'hora_asignacion' => $fecha->copy()->subHours(3)->subMinutes(30),
            'estado_actual' => 'finalizado',
            'linea_tiempo' => json_encode([
                'registro' => $fecha->copy()->subDays(1)->subHours(4)->toISOString(),
                'asignacion' => $fecha->copy()->subDays(1)->subHours(3)->subMinutes(30)->toISOString(),
                'inicio_atencion' => $fecha->copy()->subDays(1)->subHours(3)->toISOString(),
                'cierre' => $fecha->copy()->subDays(1)->subMinutes(30)->toISOString(),
            ]),
            'created_at' => $fecha->copy()->subDays(1)->subHours(3)->subMinutes(30),
            'updated_at' => $fecha->copy()->subDays(1)->subMinutes(30),
        ]);

        // Resumen
        $this->command->info('');
        $this->command->info('✅ SerenazgoTestSeeder: Datos de prueba creados exitosamente');
        $this->command->info('');
        $this->command->info('👮 Dashboard Serenazgo - Resultados esperados:');
        $this->command->info('   📊 Asignadas: 4 (todas las incidencias están asignadas a la unidad)');
        $this->command->info('   📋 Pendientes: 1 (SRNZ-TEST-001 está pendiente de iniciar)');
        $this->command->info('   🔄 En Intervención: 1 (SRNZ-TEST-002 está en proceso)');
        $this->command->info('   ✅ Atendidas Hoy: 1 (SRNZ-TEST-003 cerrada hoy)');
        $this->command->info('');
        $this->command->info('📋 Incidencias en tabla:');
        $this->command->info('   SRNZ-TEST-001 → Estado: Asignada      | Pendiente de iniciar');
        $this->command->info('   SRNZ-TEST-002 → Estado: En Intervención | Ya en atención');
        $this->command->info('   SRNZ-TEST-003 → Estado: Finalizada    | Cerrada hoy');
        $this->command->info('   SRNZ-TEST-004 → Estado: Finalizada    | Cerrada ayer');
        $this->command->info('');
        $this->command->info('🎯 Credenciales Serenazgo: oficial1@serenazgo-chiclayo.gob.pe / serenazgo123');
    }
}
