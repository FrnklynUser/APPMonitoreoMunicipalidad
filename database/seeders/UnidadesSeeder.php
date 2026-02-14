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
            ['nombre' => 'Patrulla 1', 'tipo' => 'patrulla', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Patrulla 2', 'tipo' => 'patrulla', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Moto 1', 'tipo' => 'moto', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Moto 2', 'tipo' => 'moto', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Unidad de Intervención Rápida', 'tipo' => 'unidad_rapida', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Sereno a Pie - Zona Centro', 'tipo' => 'sereno_a_pie', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Sereno a Pie - Zona Norte', 'tipo' => 'sereno_a_pie', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Cámara de Videovigilancia 1', 'tipo' => 'camara', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Cámara de Videovigilancia 2', 'tipo' => 'camara', 'disponible' => true, 'usuario_id' => null],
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
