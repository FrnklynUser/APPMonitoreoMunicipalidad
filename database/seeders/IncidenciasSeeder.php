<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IncidenciasSeeder extends Seeder
{
    public function run(): void
    {
        // ── Obtener ciudadanos de prueba ─────────────────────────────────────
        $ciudadanos = DB::table('users')->where('rol', 'ciudadano')->get();

        if ($ciudadanos->isEmpty()) {
            $this->command->warn('❌ No se encontraron usuarios ciudadano. Ejecute UserSeeder primero:');
            $this->command->warn('   php artisan db:seed --class=UserSeeder');
            return;
        }

        // Ciudadanos individuales (para asignar reportante por incidencia)
        $ciudadano1 = $ciudadanos->first();
        $ciudadano2 = $ciudadanos->count() > 1 ? $ciudadanos[1] : $ciudadano1;
        $ciudadano3 = $ciudadanos->count() > 2 ? $ciudadanos[2] : $ciudadano1;

        // ── Tipos de incidencia ──────────────────────────────────────────────
        $tipoHurto      = DB::table('tipos_incidencias')->where('nombre', 'Hurto')->first();
        $tipoRobo       = DB::table('tipos_incidencias')->where('nombre', 'Robo')->first();
        $tipoViolencia  = DB::table('tipos_incidencias')->where('nombre', 'Violencia Familiar')->first();
        $tipoEmergencia = DB::table('tipos_incidencias')->where('nombre', 'Emergencia Médica')->first();
        $tipoVandalismo = DB::table('tipos_incidencias')->where('nombre', 'Vandalismo')->first();
        $tipoAccidente  = DB::table('tipos_incidencias')->where('nombre', 'Accidente de Tránsito')->first();
        $tipoDisturbios = DB::table('tipos_incidencias')->where('nombre', 'Disturbios')->first();
        $tipoOcupacion  = DB::table('tipos_incidencias')->where('nombre', 'Ocupación de Vía Pública')->first();
        $tipoVenta      = DB::table('tipos_incidencias')->where('nombre', 'Venta Ambulante Ilegal')->first();
        $tipoRuido      = DB::table('tipos_incidencias')->where('nombre', 'Ruido Excesivo')->first();
        $tipoAnimales   = DB::table('tipos_incidencias')->where('nombre', 'Animales Sueltos')->first();

        if (!$tipoRobo) {
            $this->command->warn('❌ No se encontraron tipos de incidencia. Ejecute TiposIncidenciasSeeder primero:');
            $this->command->warn('   php artisan db:seed --class=TiposIncidenciasSeeder');
            return;
        }

        // Fallback: si no existen algunos tipos, usar el primero disponible
        $tipoHurto      = $tipoHurto      ?? $tipoRobo;
        $tipoViolencia  = $tipoViolencia  ?? $tipoRobo;
        $tipoEmergencia = $tipoEmergencia ?? $tipoRobo;
        $tipoVandalismo = $tipoVandalismo ?? $tipoRobo;
        $tipoAccidente  = $tipoAccidente  ?? $tipoRobo;
        $tipoDisturbios = $tipoDisturbios ?? $tipoRobo;
        $tipoOcupacion  = $tipoOcupacion  ?? $tipoRobo;
        $tipoVenta      = $tipoVenta      ?? $tipoRobo;
        $tipoRuido      = $tipoRuido      ?? $tipoRobo;
        $tipoAnimales   = $tipoAnimales   ?? $tipoRobo;

        // ── Unidades disponibles (priorizando a las que tienen serenazgo asignado)
        $unidades = DB::table('unidades')
            ->where('disponible', true)
            ->whereNotNull('usuario_id')
            ->get();

        if ($unidades->isEmpty()) {
            $unidades = DB::table('unidades')->where('disponible', true)->get();
        }

        if ($unidades->isEmpty()) {
            $this->command->warn('❌ No se encontraron unidades disponibles. Ejecute UnidadesSeeder primero:');
            $this->command->warn('   php artisan db:seed --class=UnidadesSeeder');
            return;
        }

        $unidad1 = $unidades->first();
        $unidad2 = $unidades->count() > 1 ? $unidades[1] : $unidad1;

        // ── Usuario Control Municipal ────────────────────────────────────────
        $controlMunicipal = DB::table('users')->where('rol', 'control_municipal')->first();

        $fecha = now();
        $prefijo = 'INC-' . $fecha->format('Ymd');

        // ════════════════════════════════════════════════════════════════════
        // INCIDENCIA 1 — Pendiente (recién reportada, sin evaluar)
        // ════════════════════════════════════════════════════════════════════
        DB::table('incidencias')->insert([
            'codigo_incidencia' => $prefijo . '-001',
            'tipo_usuario'      => 'ciudadano',
            'codigo_usuario'    => 'CIU-' . str_pad($ciudadano1->id, 5, '0', STR_PAD_LEFT),
            'usuario_id'        => $ciudadano1->id,
            'tipo_incidencia_id'=> $tipoHurto->id,
            'estado'            => 'pendiente',
            'prioridad'         => 'alta',
            'zona'              => 'Centro Histórico',
            'descripcion'       => 'Se reporta hurto de celular cerca de la Plaza de Armas. Un sujeto desconocido se acercó al transeúnte y le arrebató el dispositivo. La víctima es el Sr. ' . $ciudadano1->name . ' ' . $ciudadano1->apellidos . ' (DNI: ' . $ciudadano1->dni . ').',
            'latitud'           => -6.7731,
            'longitud'          => -79.8409,
            'precision_gps'     => 'alta',
            'fecha_registro'    => $fecha,
            'created_at'        => $fecha,
            'updated_at'        => $fecha,
        ]);

        // ════════════════════════════════════════════════════════════════════
        // INCIDENCIA 2 — En Evaluación (Control Municipal la está revisando)
        // ════════════════════════════════════════════════════════════════════
        DB::table('incidencias')->insert([
            'codigo_incidencia' => $prefijo . '-002',
            'tipo_usuario'      => 'ciudadano',
            'codigo_usuario'    => 'CIU-' . str_pad($ciudadano1->id, 5, '0', STR_PAD_LEFT),
            'usuario_id'        => $ciudadano1->id,
            'tipo_incidencia_id'=> $tipoViolencia->id,
            'estado'            => 'en_evaluacion',
            'prioridad'         => 'urgente',
            'zona'              => 'Mercado Modelo',
            'descripcion'       => 'Reporte de violencia familiar en zona residencial. Ciudadano ' . $ciudadano1->name . ' ' . ($ciudadano1->apellidos ?? '') . ' reporta gritos y golpes en vivienda vecina. Se está verificando la información antes de despachar unidad.',
            'latitud'           => -6.7510,
            'longitud'          => -79.8290,
            'precision_gps'     => 'media',
            'fecha_registro'    => $fecha->copy()->subMinutes(25),
            'created_at'        => $fecha->copy()->subMinutes(25),
            'updated_at'        => $fecha,
        ]);

        // INCIDENCIA 3 — En Proceso (despachada a serenazgo, en camino)
        // ════════════════════════════════════════════════════════════════════
        $incidenciaId3 = DB::table('incidencias')->insertGetId([
            'codigo_incidencia' => $prefijo . '-003',
            'tipo_usuario'      => 'ciudadano',
            'codigo_usuario'    => 'CIU-' . str_pad($ciudadano1->id, 5, '0', STR_PAD_LEFT),
            'usuario_id'        => $ciudadano1->id,
            'tipo_incidencia_id'=> $tipoRuido->id,
            'estado'            => 'en_proceso',
            'prioridad'         => 'media',
            'zona'              => 'Av. Victor Raúl Haya de la Torre',
            'descripcion'       => 'Ruido excesivo en vía pública. Vecinos del sector reportan música a alto volumen en horario nocturno. La unidad de serenazgo ya está en camino para verificar y solicitar cese de ruidos.',
            'latitud'           => -6.7750,
            'longitud'          => -79.8420,
            'precision_gps'     => 'alta',
            'fecha_registro'    => $fecha->copy()->subMinutes(40),
            'fecha_asignacion'  => $fecha->copy()->subMinutes(15),
            'fecha_llegada'     => $fecha->copy()->subMinutes(5),
            'created_at'        => $fecha->copy()->subMinutes(40),
            'updated_at'        => $fecha->copy()->subMinutes(5),
        ]);

        // ════════════════════════════════════════════════════════════════════
        // INCIDENCIA 4 — En Proceso (serenazgo ya está en el lugar)
        // ════════════════════════════════════════════════════════════════════
        $incidenciaId4 = DB::table('incidencias')->insertGetId([
            'codigo_incidencia' => $prefijo . '-004',
            'tipo_usuario'      => 'ciudadano',
            'codigo_usuario'    => 'CIU-' . str_pad($ciudadano1->id, 5, '0', STR_PAD_LEFT),
            'usuario_id'        => $ciudadano1->id,
            'tipo_incidencia_id'=> $tipoAccidente->id,
            'estado'            => 'en_proceso',
            'prioridad'         => 'alta',
            'zona'              => 'Ovalo Real Plaza',
            'descripcion'       => 'Accidente de tránsito entre mototaxi y automóvil. Hay un herido leve. La unidad ya está en el lugar atendiendo a los involucrados y coordinando con el SAMU.',
            'latitud'           => -6.7688,
            'longitud'          => -79.8450,
            'precision_gps'     => 'alta',
            'fecha_registro'    => $fecha->copy()->subMinutes(60),
            'fecha_asignacion'  => $fecha->copy()->subMinutes(50),
            'fecha_llegada'     => $fecha->copy()->subMinutes(42),
            'created_at'        => $fecha->copy()->subMinutes(60),
            'updated_at'        => $fecha->copy()->subMinutes(42),
        ]);

        // ════════════════════════════════════════════════════════════════════
        // INCIDENCIA 5 — Cerrado (caso cerrado exitosamente)
        // ════════════════════════════════════════════════════════════════════
        DB::table('incidencias')->insert([
            'codigo_incidencia' => $prefijo . '-005',
            'tipo_usuario'      => 'ciudadano',
            'codigo_usuario'    => 'CIU-' . str_pad($ciudadano1->id, 5, '0', STR_PAD_LEFT),
            'usuario_id'        => $ciudadano1->id,
            'tipo_incidencia_id'=> $tipoVandalismo->id,
            'estado'            => 'cerrado',
            'prioridad'         => 'baja',
            'zona'              => 'Parque Infantil',
            'descripcion'       => 'Vandalismo en juegos del parque. Grafitis en paredes del área pública. La unidad de serenazgo identificó a los responsables y notificó a la fiscalía. Caso cerrado.',
            'latitud'           => -6.7800,
            'longitud'          => -79.8350,
            'precision_gps'     => 'media',
            'fecha_registro'    => $fecha->copy()->subHours(3),
            'fecha_asignacion'  => $fecha->copy()->subHours(2)->subMinutes(45),
            'fecha_llegada'     => $fecha->copy()->subHours(2)->subMinutes(30),
            'fecha_cierre'      => $fecha->copy()->subHours(1),
            'created_at'        => $fecha->copy()->subHours(3),
            'updated_at'        => $fecha->copy()->subHours(1),
        ]);
        // ════════════════════════════════════════════════════════════════════
        // INCIDENCIA 6 — No Procede (evaluada y rechazada)
        // ════════════════════════════════════════════════════════════════════
        DB::table('incidencias')->insert([
            'codigo_incidencia' => $prefijo . '-006',
            'tipo_usuario'      => 'ciudadano',
            'codigo_usuario'    => 'CIU-' . str_pad($ciudadano1->id, 5, '0', STR_PAD_LEFT),
            'usuario_id'        => $ciudadano1->id,
            'tipo_incidencia_id'=> $tipoOcupacion->id,
            'estado'            => 'no_procede',
            'prioridad'         => 'baja',
            'zona'              => 'Urbanización Santa Victoria',
            'descripcion'       => 'Reporte de ocupación de vía pública. Tras la evaluación se determinó que se trata de una manifestación autorizada. El reporte no procede para intervención de serenazgo.',
            'latitud'           => -6.7820,
            'longitud'          => -79.8480,
            'precision_gps'     => 'alta',
            'fecha_registro'    => $fecha->copy()->subHours(5),
            'created_at'        => $fecha->copy()->subHours(5),
            'updated_at'        => $fecha->copy()->subHours(4),
        ]);

        // ════════════════════════════════════════════════════════════════════
        // INCIDENCIA 7 — Cerrado (atención finalizada y archivada)
        // ════════════════════════════════════════════════════════════════════
        DB::table('incidencias')->insert([
            'codigo_incidencia' => $prefijo . '-007',
            'tipo_usuario'      => 'ciudadano',
            'codigo_usuario'    => 'CIU-' . str_pad($ciudadano1->id, 5, '0', STR_PAD_LEFT),
            'usuario_id'        => $ciudadano1->id,
            'tipo_incidencia_id'=> $tipoVenta->id,
            'estado'            => 'cerrado',
            'prioridad'         => 'media',
            'zona'              => 'Mercado Central',
            'descripcion'       => 'Venta ambulante ilegal en zona peatonal. La unidad de serenazgo llegó al lugar, retiró los puestos no autorizados y se coordinó con la Sub Gerencia de Comercio Ambulatorio. El caso ha sido cerrado en el sistema municipal.',
            'latitud'           => -6.7620,
            'longitud'          => -79.8250,
            'precision_gps'     => 'alta',
            'fecha_registro'    => $fecha->copy()->subDays(1)->subHours(2),
            'fecha_asignacion'  => $fecha->copy()->subDays(1)->subHours(1)->subMinutes(45),
            'fecha_llegada'     => $fecha->copy()->subDays(1)->subHours(1)->subMinutes(30),
            'fecha_cierre'      => $fecha->copy()->subDays(1)->subMinutes(30),
            'created_at'        => $fecha->copy()->subDays(1)->subHours(2),
            'updated_at'        => $fecha->copy()->subDays(1)->subMinutes(30),
        ]);

        // ════════════════════════════════════════════════════════════════════
        // ASIGNACIONES para incidencias 3 y 4
        // ════════════════════════════════════════════════════════════════════
        if ($controlMunicipal) {
            // Asignación para INC-003 (en_proceso)
            DB::table('asignaciones')->insert([
                'incidencia_id'       => $incidenciaId3,
                'unidad_id'           => $unidad1->id,
                'usuario_registro_id' => $controlMunicipal->id,
                'mensaje'             => 'Se requiere intervención por disturbio sonoro en zona residencial. Verificar y solicitar cese de ruidos.',
                'fecha_asignacion'    => $fecha->copy()->subMinutes(15),
                'hora_asignacion'     => $fecha->copy()->subMinutes(15),
                'estado_actual'       => 'en_proceso',
                'linea_tiempo'        => json_encode([
                    'registro'        => $fecha->copy()->subMinutes(40)->toISOString(),
                    'asignacion'      => $fecha->copy()->subMinutes(15)->toISOString(),
                    'inicio_atencion' => $fecha->copy()->subMinutes(5)->toISOString(),
                ]),
                'created_at'          => $fecha->copy()->subMinutes(15),
                'updated_at'          => $fecha->copy()->subMinutes(5),
            ]);

            // Asignación para INC-004 (en_proceso)
            DB::table('asignaciones')->insert([
                'incidencia_id'       => $incidenciaId4,
                'unidad_id'           => $unidad2->id,
                'usuario_registro_id' => $controlMunicipal->id,
                'mensaje'             => 'Accidente con herido. Coordinar con SAMU. Asegurar el perímetro y elaborar informe.',
                'fecha_asignacion'    => $fecha->copy()->subMinutes(50),
                'hora_asignacion'     => $fecha->copy()->subMinutes(50),
                'estado_actual'       => 'en_proceso',
                'linea_tiempo'        => json_encode([
                    'registro'        => $fecha->copy()->subMinutes(60)->toISOString(),
                    'asignacion'      => $fecha->copy()->subMinutes(50)->toISOString(),
                    'inicio_atencion' => $fecha->copy()->subMinutes(42)->toISOString(),
                ]),
                'created_at'          => $fecha->copy()->subMinutes(50),
                'updated_at'          => $fecha->copy()->subMinutes(42),
            ]);

            // Marcar unidades como no disponibles (están ocupadas)
            DB::table('unidades')->where('id', $unidad1->id)->update(['disponible' => false]);
            DB::table('unidades')->where('id', $unidad2->id)->update(['disponible' => false]);
        }

        // ── Resumen en consola ───────────────────────────────────────────────
        $this->command->info('');
        $this->command->info('✅ IncidenciasSeeder: Incidencias de prueba creadas exitosamente');
        $this->command->info('');
        $this->command->info('   📋 ' . $prefijo . '-001 → Estado: Pendiente    | Prioridad: Alta    | Zona: Centro Histórico');
        $this->command->info('   📋 ' . $prefijo . '-002 → Estado: En Evaluación| Prioridad: Urgente | Zona: Mercado Modelo');
        $this->command->info('   📋 ' . $prefijo . '-003 → Estado: En Proceso   | Prioridad: Media   | Zona: Av. Haya de la Torre');
        $this->command->info('   📋 ' . $prefijo . '-004 → Estado: En Proceso   | Prioridad: Alta    | Zona: Ovalo Real Plaza');
        $this->command->info('   📋 ' . $prefijo . '-005 → Estado: Cerrado      | Prioridad: Baja    | Zona: Parque Infantil');
        $this->command->info('   📋 ' . $prefijo . '-006 → Estado: No Procede    | Prioridad: Baja    | Zona: Urb. Santa Victoria');
        $this->command->info('   📋 ' . $prefijo . '-007 → Estado: Cerrado      | Prioridad: Media   | Zona: Mercado Central');
        $this->command->info('');
        $this->command->info('🔑 Credenciales de prueba:');
        $this->command->info('   👤 Ciudadano 1 : ' . $ciudadano1->email . ' / ciudadano123');
        $this->command->info('   🏛️  Control Mun.: ' . ($controlMunicipal ? $controlMunicipal->email : 'N/A') . ' / control123');
    }
}
