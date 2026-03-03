<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiposIncidenciasSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            ['nombre' => 'Hurto', 'descripcion' => 'Sustracción de bienes sin violencia o intimidación', 'activo' => true],
            ['nombre' => 'Robo', 'descripcion' => 'Sustracción de bienes con violencia o intimidación', 'activo' => true],
            ['nombre' => 'Violencia Familiar', 'descripcion' => 'Actos de violencia entre miembros de una familia', 'activo' => true],
            ['nombre' => 'Emergencia Médica', 'descripcion' => 'Situaciones que requieren atención médica urgente', 'activo' => true],
            ['nombre' => 'Vandalismo', 'descripcion' => 'Daño intencional a propiedad pública o privada', 'activo' => true],
            ['nombre' => 'Accidente de Tránsito', 'descripcion' => 'Colisiones o incidentes vehiculares en vías públicas', 'activo' => true],
            ['nombre' => 'Disturbios', 'descripcion' => 'Alteración del orden público y tranquilidad ciudadana', 'activo' => true],
            ['nombre' => 'Ocupación de Vía Pública', 'descripcion' => 'Bloqueo o uso indebido de espacios públicos', 'activo' => true],
            ['nombre' => 'Venta Ambulante Ilegal', 'descripcion' => 'Comercio informal en espacios no autorizados', 'activo' => true],
            ['nombre' => 'Ruido Excesivo', 'descripcion' => 'Perturbación de la tranquilidad por sonidos intensos', 'activo' => true],
            ['nombre' => 'Animales Sueltos', 'descripcion' => 'Animales domésticos o de granja sin control en espacios públicos', 'activo' => true],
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
