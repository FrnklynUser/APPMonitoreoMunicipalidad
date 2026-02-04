<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnidadesSeeder extends Seeder
{
    public function run(): void
    {
        $unidades = [
            ['nombre' => 'Patrulla 1', 'tipo' => 'patrulla', 'disponible' => true],
            ['nombre' => 'Patrulla 2', 'tipo' => 'patrulla', 'disponible' => true],
            ['nombre' => 'Moto 1', 'tipo' => 'moto', 'disponible' => true],
            ['nombre' => 'Moto 2', 'tipo' => 'moto', 'disponible' => true],
            ['nombre' => 'Unidad de Intervención Rápida', 'tipo' => 'unidad_rapida', 'disponible' => true],
            ['nombre' => 'Sereno a Pie - Zona Centro', 'tipo' => 'sereno_a_pie', 'disponible' => true],
            ['nombre' => 'Sereno a Pie - Zona Norte', 'tipo' => 'sereno_a_pie', 'disponible' => true],
            ['nombre' => 'Cámara de Videovigilancia 1', 'tipo' => 'camara', 'disponible' => true],
            ['nombre' => 'Cámara de Videovigilancia 2', 'tipo' => 'camara', 'disponible' => true],
        ];

        foreach ($unidades as $unidad) {
            DB::table('unidades')->insert([
                'nombre' => $unidad['nombre'],
                'tipo_unidad' => $unidad['tipo'],
                'disponible' => $unidad['disponible'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
