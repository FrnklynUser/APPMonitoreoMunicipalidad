<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiposIncidenciasSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            ['nombre' => 'Robo / Hurto', 'descripcion' => 'Sustracción de bienes o pertenencias', 'activo' => true],
            ['nombre' => 'Violencia / Agresión', 'descripcion' => 'Actos de violencia física o verbal', 'activo' => true],
            ['nombre' => 'Emergencia Médica', 'descripcion' => 'Situaciones que requieren atención médica urgente', 'activo' => true],
            ['nombre' => 'Vandalismo', 'descripcion' => 'Daño intencional a propiedad pública o privada', 'activo' => true],
            ['nombre' => 'Accidente de Tránsito', 'descripcion' => 'Colisiones o incidentes vehiculares', 'activo' => true],
            ['nombre' => 'Disturbios', 'descripcion' => 'Alteración del orden público', 'activo' => true],
            ['nombre' => 'Otro', 'descripcion' => 'Otros tipos de incidencias no clasificadas', 'activo' => true],
        ];

        foreach ($tipos as $tipo) {
            DB::table('tipos_incidencias')->insert([
                'nombre' => $tipo['nombre'],
                'descripcion' => $tipo['descripcion'],
                'activo' => $tipo['activo'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
