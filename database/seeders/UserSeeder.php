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
        // ── CIUDADANOS (usuarios que reportan incidencias) ──────────────────
        $citizens = [
            [
                'name'      => 'Juan Carlos',
                'apellidos' => 'Pérez Gonzales',
                'email'     => 'juan.perez@outlook.com',
                'password'  => Hash::make('ciudadano123'),
                'dni'       => '45678901',
                'domicilio' => 'Jr. Bolognesi 245, Chiclayo',
            ],
        ];

        foreach ($citizens as $citizen) {
            \App\Models\User::updateOrCreate(
                ['email' => $citizen['email']],
                array_merge($citizen, [
                    'rol'               => 'ciudadano',
                    'email_verified_at' => now(),
                ])
            );
        }

        // ── CONTROL MUNICIPAL (cuentas creadas por el administrador) ────────
        $controlUsers = [
            [
                'name'      => 'Jorge Luis',
                'apellidos' => 'Pereda Pereda',
                'email'     => 'pperedaj@uss.edu.pe',
                'password'  => Hash::make('control123'),
                'dni'       => '75203040',
                'domicilio' => 'Salaverry 1220, Chiclayo',
            ],
        ];

        foreach ($controlUsers as $controlUser) {
            \App\Models\User::updateOrCreate(
                ['email' => $controlUser['email']],
                array_merge($controlUser, [
                    'rol'               => 'control_municipal',
                    'email_verified_at' => now(),
                ])
            );
        }

        // ── SERENAZGO (cuentas creadas por el administrador) ────────────────
        $serenazgoUsers = [
            [
                'name'      => 'Jorge Javier',
                'apellidos' => 'Huamán Díaz',
                'email'     => 'oficial1@serenazgo-chiclayo.gob.pe',
                'password'  => Hash::make('serenazgo123'),
                'dni'       => '20304050',
                'domicilio' => 'Av. Pedro Ruiz 780, Chiclayo',
            ],
        ];

        foreach ($serenazgoUsers as $serenazgoUser) {
            \App\Models\User::updateOrCreate(
                ['email' => $serenazgoUser['email']],
                array_merge($serenazgoUser, [
                    'rol'               => 'serenazgo',
                    'email_verified_at' => now(),
                ])
            );
        }

        $this->command->info('');
        $this->command->info('✅ UserSeeder: Usuarios creados exitosamente');
        $this->command->info('   Ciudadano      : juan.perez@outlook.com / ciudadano123');
        $this->command->info('   Control Mun.   : pperedaj@uss.edu.pe / control123');
        $this->command->info('   Serenazgo      : oficial1@serenazgo-chiclayo.gob.pe / serenazgo123');
        $this->command->info('');
    }
}
