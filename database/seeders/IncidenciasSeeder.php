<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IncidenciasSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener usuario ciudadano directamente de la base de datos
        $ciudadano = DB::table('users')->where('email', 'carlos.ruiz@upeu.edu.pe')->first();
        
        if (!$ciudadano) {
            $this->command->warn('❌ No se encontró el usuario ciudadano. Ejecute UserSeeder primero:');
            $this->command->warn('   php artisan db:seed --class=UserSeeder');
            return;
        }

        // Obtener tipo de incidencia (Robo/Hurto) directamente
        $tipoRobo = DB::table('tipos_incidencias')->where('nombre', 'Robo / Hurto')->first();
        
        if (!$tipoRobo) {
            $this->command->warn('❌ No se encontró el tipo de incidencia. Ejecute TiposIncidenciasSeeder primero:');
            $this->command->warn('   php artisan db:seed --class=TiposIncidenciasSeeder');
            return;
        }

        // Verificar si ya existe una incidencia de prueba
        $existe = DB::table('incidencias')
            ->where('codigo_incidencia', 'INC-' . date('Ymd') . '-001')
            ->exists();
        
        if ($existe) {
            $this->command->info('ℹ️ La incidencia de prueba ya existe.');
            return;
        }

        // Coordenadas de Chiclayo (cerca de Plaza de Armas)
        $latitud = -6.7731;
        $longitud = -79.8409;

        // Crear incidencia de prueba
        $incidenciaId = DB::table('incidencias')->insertGetId([
            'codigo_incidencia' => 'INC-' . date('Ymd') . '-001',
            'usuario_id' => $ciudadano->id,
            'tipo_incidencia_id' => $tipoRobo->id,
            'estado' => 'pendiente',
            'descripcion' => 'Se reporta un intento de robo en la zona. Un sujeto en motocicleta intentó arrebatar el celular a un transeúnte cerca de la Plaza de Armas. Se solicitó apoyo de Serenazgo.',
            'latitud' => $latitud,
            'longitud' => $longitud,
            'precision_gps' => 'alta', // Precisión < 20m
            'fecha_registro' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("");
        $this->command->info("✅ Incidencia de prueba creada exitosamente:");
        $this->command->info("   📋 Código: INC-" . date('Ymd') . "-001");
        $this->command->info("   👤 Ciudadano: {$ciudadano->name} ({$ciudadano->email})");
        $this->command->info("   ⚠️ Tipo: Robo / Hurto");
        $this->command->info("   📍 Ubicación: {$latitud}, {$longitud} (Chiclayo - Plaza de Armas)");
        $this->command->info("   🎯 Precisión GPS: Alta (< 20m)");
        $this->command->info("   📊 Estado: Pendiente");
        $this->command->info("");
        $this->command->info("🔗 Puede verificar la incidencia en:");
        $this->command->info("   http://127.0.0.1:8000/ciudadano/incidencias/{$incidenciaId}");
        $this->command->info("");
        $this->command->info("🔑 Login como ciudadano:");
        $this->command->info("   Email: ciudadano@ejemplo.com");
        $this->command->info("   Password: ciudadano123");
    }
}
