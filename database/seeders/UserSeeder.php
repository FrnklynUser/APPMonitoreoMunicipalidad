<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario Ciudadano
        \App\Models\User::create([
            'name' => 'Usuario Demo',
            'email' => 'usuario@ejemplo.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Usuario Admin
        \App\Models\User::create([
            'name' => 'Administrador',
            'email' => 'admin@gestordereportes.com',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);

        // Usuario Operador
        \App\Models\User::create([
            'name' => 'Operador Serenazgo',
            'email' => 'operador@serenazgo.gob.pe',
            'password' => \Illuminate\Support\Facades\Hash::make('operador123'),
            'email_verified_at' => now(),
        ]);
    }
}
