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
            'name' => 'Usuario Ciudadano',
            'email' => 'ciudadano@ejemplo.com',
            'password' => \Illuminate\Support\Facades\Hash::make('ciudadano123'),
            'email_verified_at' => now(),
            'rol' => 'ciudadano',
        ]);

        // Usuario Control Municipal
        \App\Models\User::create([
            'name' => 'Personal Control Municipal',
            'email' => 'control@municipalidad.gob.pe',
            'password' => \Illuminate\Support\Facades\Hash::make('control123'),
            'email_verified_at' => now(),
            'rol' => 'control_municipal',
        ]);

        // Usuario Serenazgo
        \App\Models\User::create([
            'name' => 'Personal Serenazgo',
            'email' => 'serenazgo@serenazgo.gob.pe',
            'password' => \Illuminate\Support\Facades\Hash::make('serenazgo123'),
            'email_verified_at' => now(),
            'rol' => 'serenazgo',
        ]);
    }
}
