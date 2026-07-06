<?php

namespace Database\Seeders;

use App\Models\Unidad;
use App\Models\User;
use Illuminate\Database\Seeder;

class UnidadesSeeder extends Seeder
{
    public function run(): void
    {
        $sereno = User::where('email', 'oficial1@serenazgo-chiclayo.gob.pe')->first();

        $unidades = [
            ['nombre' => 'Patrulla La Victoria Sector A',             'tipo' => 'patrulla',      'disponible' => true,  'asignar_sereno' => true],
            ['nombre' => 'Patrulla La Victoria Sector B',             'tipo' => 'patrulla',      'disponible' => true,  'asignar_sereno' => false],
            ['nombre' => 'Patrulla Urb. Santa Victoria',              'tipo' => 'patrulla',      'disponible' => true,  'asignar_sereno' => false],
            ['nombre' => 'Patrulla Pueblo Joven San Antonio',         'tipo' => 'patrulla',      'disponible' => true,  'asignar_sereno' => false],
            ['nombre' => 'Moto La Victoria Centro',                   'tipo' => 'moto',          'disponible' => true,  'asignar_sereno' => false],
            ['nombre' => 'Moto Urb. Villarreal',                      'tipo' => 'moto',          'disponible' => true,  'asignar_sereno' => false],
            ['nombre' => 'Moto Pasaje Los Incas',                     'tipo' => 'moto',          'disponible' => true,  'asignar_sereno' => false],
            ['nombre' => 'Unidad Rápida La Victoria',                 'tipo' => 'unidad_rapida', 'disponible' => true,  'asignar_sereno' => false],
            ['nombre' => 'Unidad de Respuesta Inmediata LV',          'tipo' => 'unidad_rapida', 'disponible' => true,  'asignar_sereno' => false],
            ['nombre' => 'Sereno Parque La Victoria',                 'tipo' => 'sereno_a_pie',  'disponible' => true,  'asignar_sereno' => false],
            ['nombre' => 'Sereno Mercado La Victoria',                'tipo' => 'sereno_a_pie',  'disponible' => true,  'asignar_sereno' => false],
            ['nombre' => 'Sereno Hospital Regional Lambayeque',       'tipo' => 'sereno_a_pie',  'disponible' => true,  'asignar_sereno' => false],
            ['nombre' => 'Sereno Av. Victor Raúl Haya de la Torre',  'tipo' => 'sereno_a_pie',  'disponible' => true,  'asignar_sereno' => false],
            ['nombre' => 'Cámara Vigilancia Parque La Victoria',      'tipo' => 'camara',        'disponible' => true,  'asignar_sereno' => false],
            ['nombre' => 'Cámara Vigilancia Mercado La Victoria',     'tipo' => 'camara',        'disponible' => true,  'asignar_sereno' => false],
        ];

        $serenos = User::where('rol', 'serenazgo')->get();

        foreach ($unidades as $index => $unidad) {
            $usuarioId = null;
            if (isset($unidad['asignar_sereno']) && $unidad['asignar_sereno']) {
                $usuarioId = $serenos->first()->id ?? null;
            } else if ($serenos->count() > 1 && $index > 0 && $index < $serenos->count()) {
                $usuarioId = $serenos[$index]->id;
            }

            Unidad::updateOrCreate(
                ['nombre' => $unidad['nombre']],
                [
                    'tipo_unidad' => $unidad['tipo'],
                    'disponible'  => $unidad['disponible'],
                    'usuario_id'  => $usuarioId,
                ]
            );
        }

        $this->command->info('Unidades creadas o actualizadas exitosamente.');
        if ($sereno) {
            $this->command->info("Unidad asignada a {$sereno->name}: Patrulla La Victoria Sector A");
        }
    }
}
