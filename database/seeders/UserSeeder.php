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
            [
                'name'      => 'Miguel Ángel',
                'apellidos' => 'Sánchez Rivera',
                'email'     => 'director.seguridad@municipalidadchiclayo.gob.pe',
                'password'  => Hash::make('control101'),
                'dni'       => '10506070',
                'domicilio' => 'Jr. Libertad 234, Chiclayo',
            ],
            [
                'name'      => 'Carmen Rosa',
                'apellidos' => 'Díaz Morales',
                'email'     => 'jefe.patrullas@munichiclayo.pe',
                'password'  => Hash::make('control202'),
                'dni'       => '10607080',
                'domicilio' => 'Av. Bolognesi 789, Chiclayo',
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
            [
                'name'      => 'Roberto Carlos',
                'apellidos' => 'Vega Mendoza',
                'email'     => 'oficial3@serenazgo-chiclayo.gob.pe',
                'password'  => Hash::make('serenazgo101'),
                'dni'       => '20607080',
                'domicilio' => 'Av. José Leonardo Ortiz 920, Chiclayo',
            ],
            [
                'name'      => 'Francisco Javier',
                'apellidos' => 'Ramos Soto',
                'email'     => 'oficial4@serenazgo.gob.pe',
                'password'  => Hash::make('serenazgo202'),
                'dni'       => '20708090',
                'domicilio' => 'Jr. Chiclayo 145, Chiclayo',
            ],
            [
                'name'      => 'Antonio José',
                'apellidos' => 'Gutiérrez León',
                'email'     => 'suboficial1@serenazgochiclayo.pe',
                'password'  => Hash::make('serenazgo303'),
                'dni'       => '20809010',
                'domicilio' => 'Calle Miguel Grau 678, Chiclayo',
            ],
            [
                'name'      => 'Víctor Hugo',
                'apellidos' => 'Herrera Ponce',
                'email'     => 'oficial5@serenazgo-chiclayo.gob.pe',
                'password'  => Hash::make('serenazgo404'),
                'dni'       => '20901020',
                'domicilio' => 'Av. Francisco Bolognesi 1234, Chiclayo',
            ],
            [
                'name'      => 'Raúl Eduardo',
                'apellidos' => 'Navarro Silva',
                'email'     => 'suboficial2@serenazgo.gob.pe',
                'password'  => Hash::make('serenazgo505'),
                'dni'       => '21002030',
                'domicilio' => 'Jr. Lambayeque 567, Chiclayo',
            ],
            [
                'name'      => 'Fernando Luis',
                'apellidos' => 'Castro Ríos',
                'email'     => 'oficial6@serenazgochiclayo.pe',
                'password'  => Hash::make('serenazgo606'),
                'dni'       => '21103040',
                'domicilio' => 'Av. Víctor Raúl Haya de la Torre 890, Chiclayo',
            ],
            [
                'name'      => 'Héctor Manuel',
                'apellidos' => 'Ortega Flores',
                'email'     => 'sargento2@serenazgo-chiclayo.gob.pe',
                'password'  => Hash::make('serenazgo707'),
                'dni'       => '21204050',
                'domicilio' => 'Calle 7 de Enero 234, Chiclayo',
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
        $this->command->info('   Control Mun.  : 5  (jose.angel / ricardo.andres / lucia.beatriz / miguel.angel / carmen.rosa)');
        $this->command->info('   Serenazgo      : 10 (jorge.javier / pedro.manuel / esteban.felipe / roberto.carlos / francisco.javier...)');
        $this->command->info('');
        $this->command->info('📋 Nota: En producción, las cuentas de Control Municipal y Serenazgo');
        $this->command->info('         deben crearse mediante el panel de administración.');
    }
}
