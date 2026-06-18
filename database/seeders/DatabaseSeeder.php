<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Following RBAC security architecture:
     * - Users are created via UserSeeder with proper role assignments
     * - Control Municipal and Serenazgo accounts represent admin-created users
     * - Ciudadano accounts represent public registration users
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            TiposIncidenciasSeeder::class,
            UnidadesSeeder::class,
            IncidenciasSeeder::class,
        ]);

        $ciudadano = \App\Models\User::where('email', 'juan.perez@outlook.com')->first();
        $sereno = \App\Models\User::where('email', 'oficial1@serenazgo-chiclayo.gob.pe')->first();
        $unidadSereno = $sereno ? \App\Models\Unidad::where('usuario_id', $sereno->id)->first() : null;

        $this->command->info('✅ Seeding completado.');
        $this->command->info('   Ciudadano        : ' . \App\Models\User::where('rol', 'ciudadano')->count());
        $this->command->info('   Control Municipal: ' . \App\Models\User::where('rol', 'control_municipal')->count());
        $this->command->info('   Serenazgo        : ' . \App\Models\User::where('rol', 'serenazgo')->count());
        if ($ciudadano) {
            $this->command->info('   Incidencias Juan : ' . \App\Models\Incidencia::where('usuario_id', $ciudadano->id)->count());
        }
        if ($unidadSereno) {
            $this->command->info('   Casos del sereno : ' . \App\Models\Incidencia::whereHas('asignaciones', fn ($q) => $q->where('unidad_id', $unidadSereno->id))->count());
        }
    }
}
