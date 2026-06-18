<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UnidadesSeeder extends Seeder
{
    public function run(): void
    {
        // Get serenazgo users to assign to units
        $serenazgoUsers = User::where('rol', 'serenazgo')->get();
        
        $unidades = [
            ['nombre' => 'Patrulla La Victoria Sector A',             'tipo' => 'patrulla',      'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Patrulla La Victoria Sector B',             'tipo' => 'patrulla',      'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Patrulla Urb. Santa Victoria',              'tipo' => 'patrulla',      'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Patrulla Pueblo Joven San Antonio',         'tipo' => 'patrulla',      'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Moto La Victoria Centro',                   'tipo' => 'moto',          'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Moto Urb. Villarreal',                      'tipo' => 'moto',          'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Moto Pasaje Los Incas',                     'tipo' => 'moto',          'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Unidad Rápida La Victoria',                 'tipo' => 'unidad_rapida', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Unidad de Respuesta Inmediata LV',          'tipo' => 'unidad_rapida', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Sereno Parque La Victoria',                 'tipo' => 'sereno_a_pie',  'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Sereno Mercado La Victoria',                'tipo' => 'sereno_a_pie',  'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Sereno Hospital Regional Lambayeque',       'tipo' => 'sereno_a_pie',  'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Sereno Av. Victor Raúl Haya de la Torre',  'tipo' => 'sereno_a_pie',  'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Cámara Vigilancia Parque La Victoria',      'tipo' => 'camara',        'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Cámara Vigilancia Mercado La Victoria',     'tipo' => 'camara',        'disponible' => true, 'usuario_id' => null],
        ];

        foreach ($unidades as $index => $unidad) {
            // Assign serenazgo user to first units if available
            $usuarioId = null;
            if ($serenazgoUsers->count() > 0 && $index < $serenazgoUsers->count()) {
                $usuarioId = $serenazgoUsers[$index]->id;
            }
            
            DB::table('unidades')->insert([
                'nombre' => $unidad['nombre'],
                'tipo_unidad' => $unidad['tipo'],
                'disponible' => $unidad['disponible'],
                'usuario_id' => $usuarioId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        $this->command->info('Unidades creadas exitosamente.');
        if ($serenazgoUsers->count() > 0) {
            $this->command->info('Se asignaron ' . min($serenazgoUsers->count(), count($unidades)) . ' unidades a usuarios serenazgo.');
        }
    }
}
