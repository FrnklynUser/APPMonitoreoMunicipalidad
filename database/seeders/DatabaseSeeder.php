<?php

namespace Database\Seeders;

use App\Models\User;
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
        
        $this->command->info('✅ Database seeding completed successfully!');
        $this->command->info('📊 Current user distribution:');
        $this->command->info('   Ciudadano: ' . User::where('rol', 'ciudadano')->count());
        $this->command->info('   Control Municipal: ' . User::where('rol', 'control_municipal')->count());
        $this->command->info('   Serenazgo: ' . User::where('rol', 'serenazgo')->count());
    }
}
