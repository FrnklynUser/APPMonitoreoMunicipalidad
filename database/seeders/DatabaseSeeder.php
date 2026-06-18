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
            IncidenciasSeeder::class, // <-- Nuevo seeder agregado con 30 incidencias reales
        ]);

        $this->command->info('✅ Seeding completado.');
        $this->command->info('   Ciudadano        : ' . \App\Models\User::where('rol', 'ciudadano')->count());
        $this->command->info('   Control Municipal: ' . \App\Models\User::where('rol', 'control_municipal')->count());
        $this->command->info('   Serenazgo        : ' . \App\Models\User::where('rol', 'serenazgo')->count());
    }
}
