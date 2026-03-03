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
            ['nombre' => 'Patrulla Plaza de Armas', 'tipo' => 'patrulla', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Patrulla Mercado Modelo', 'tipo' => 'patrulla', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Patrulla Chiclayo Norte', 'tipo' => 'patrulla', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Patrulla Chiclayo Sur', 'tipo' => 'patrulla', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Moto Centro Histórico', 'tipo' => 'moto', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Moto José Leonardo Ortiz', 'tipo' => 'moto', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Moto Victor Raúl Haya de la Torre', 'tipo' => 'moto', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Unidad de Emergencia Chiclayo', 'tipo' => 'unidad_rapida', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Unidad de Respuesta Inmediata', 'tipo' => 'unidad_rapida', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Sereno Plaza Mayor', 'tipo' => 'sereno_a_pie', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Sereno Terminal Terrestre', 'tipo' => 'sereno_a_pie', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Sereno Hospital Almanzor Aguinaga', 'tipo' => 'sereno_a_pie', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Sereno Universidad Pedro Ruiz Gallo', 'tipo' => 'sereno_a_pie', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Cámara Videovigilancia Plaza de Armas', 'tipo' => 'camara', 'disponible' => true, 'usuario_id' => null],
            ['nombre' => 'Cámara Videovigilancia Mercado Central', 'tipo' => 'camara', 'disponible' => true, 'usuario_id' => null],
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
