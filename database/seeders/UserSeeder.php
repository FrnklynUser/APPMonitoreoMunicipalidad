<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Following the RBAC security architecture:
     * - Ciudadano: Public registration users
     * - Control Municipal: Admin-created accounts
     * - Serenazgo: Admin-created accounts with unit assignment
     */
    public function run(): void
    {
        // Ciudadano users (representing public registration)
        $citizens = [
            [
                'name' => 'Juan Pérez Gonzales',
                'email' => 'juan.perez@outlook.com',
                'password' => Hash::make('ciudadano123'),
            ],
            [
                'name' => 'María López Torres',
                'email' => 'maria.lopez@gmail.com',
                'password' => Hash::make('ciudadano456'),
            ],
            [
                'name' => 'Carlos Ruiz Medina',
                'email' => 'carlos.ruiz@upeu.edu.pe',
                'password' => Hash::make('ciudadano789'),
            ],
        ];

        foreach ($citizens as $citizen) {
            \App\Models\User::create(array_merge($citizen, [
                'rol' => 'ciudadano',
                'email_verified_at' => now(),
            ]));
        }

        // Control Municipal users (admin-created accounts)
        $controlUsers = [
            [
                'name' => 'Administrador Municipal',
                'email' => 'admin@municipalidad-chiclayo.gob.pe',
                'password' => Hash::make('control123'),
            ],
            [
                'name' => 'Supervisor de Seguridad',
                'email' => 'supervisor.seguridad@municipalidad.gob.pe',
                'password' => Hash::make('control456'),
            ],
            [
                'name' => 'Coordinador de Incidentes',
                'email' => 'coordinador.incidentes@munichiclayo.pe',
                'password' => Hash::make('control789'),
            ],
        ];

        foreach ($controlUsers as $controlUser) {
            \App\Models\User::create(array_merge($controlUser, [
                'rol' => 'control_municipal',
                'email_verified_at' => now(),
            ]));
        }

        // Serenazgo users (admin-created accounts)
        $serenazgoUsers = [
            [
                'name' => 'Oficial Patrullero 1',
                'email' => 'oficial1@serenazgo-chiclayo.gob.pe',
                'password' => Hash::make('serenazgo123'),
            ],
            [
                'name' => 'Oficial Patrullero 2',
                'email' => 'oficial2@serenazgo.gob.pe',
                'password' => Hash::make('serenazgo456'),
            ],
            [
                'name' => 'Sargento de Guardia',
                'email' => 'sargento.guardia@serenazgochiclayo.pe',
                'password' => Hash::make('serenazgo789'),
            ],
        ];

        foreach ($serenazgoUsers as $serenazgoUser) {
            \App\Models\User::create(array_merge($serenazgoUser, [
                'rol' => 'serenazgo',
                'email_verified_at' => now(),
            ]));
        }

        $this->command->info('✅ UserSeeder: Created 3 Ciudadano, 3 Control Municipal, and 3 Serenazgo users');
        $this->command->info('📋 Note: In production, Control Municipal and Serenazgo accounts should be created via admin commands');
    }
}
