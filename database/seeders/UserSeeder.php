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
                'name'      => 'Jose Angel',
                'apellidos' => 'Rodriguez Vargas',
                'email'     => 'admin@municipalidad-chiclayo.gob.pe',
                'password'  => Hash::make('control123'),
                'dni'       => '10203040',
                'domicilio' => 'Municipalidad de Chiclayo, Plaza de Armas s/n',
            ],
            [
                'name'      => 'Ricardo Andres',
                'apellidos' => 'Vásquez Saavedra',
                'email'     => 'supervisor.seguridad@municipalidad.gob.pe',
                'password'  => Hash::make('control456'),
                'dni'       => '10304050',
                'domicilio' => 'Av. Salaverry 1200, Chiclayo',
            ],
            [
                'name'      => 'Lucía Beatriz',
                'apellidos' => 'Fernández Bustamante',
                'email'     => 'coordinador.incidentes@munichiclayo.pe',
                'password'  => Hash::make('control789'),
                'dni'       => '10405060',
                'domicilio' => 'Calle San José 450, Chiclayo',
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
            [
                'name'      => 'Pedro Manuel',
                'apellidos' => 'Salazar Campos',
                'email'     => 'oficial2@serenazgo.gob.pe',
                'password'  => Hash::make('serenazgo456'),
                'dni'       => '20405060',
                'domicilio' => 'Jr. Manuel María Izaga 340, Chiclayo',
            ],
            [
                'name'      => 'Esteban Felipe',
                'apellidos' => 'Quispe Llanos',
                'email'     => 'sargento.guardia@serenazgochiclayo.pe',
                'password'  => Hash::make('serenazgo789'),
                'dni'       => '20506070',
                'domicilio' => 'Calle Elías Aguirre 560, Chiclayo',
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
        $this->command->info('   Ciudadanos     : 1  (juan.carlos)');
        $this->command->info('   Control Mun.  : 3  (jose.angel / ricardo.andres / lucia.beatriz)');
        $this->command->info('   Serenazgo      : 3  (jorge.javier / pedro.manuel / esteban.felipe)');
        $this->command->info('');
        $this->command->info('📋 Nota: En producción, las cuentas de Control Municipal y Serenazgo');
        $this->command->info('         deben crearse mediante el panel de administración.');
    }
}
