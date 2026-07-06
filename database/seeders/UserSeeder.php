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
                'domicilio' => 'Jr. Bolognesi 245, Distrito de La Victoria',
            ],
        ];

        $nombres = ['María', 'Carlos', 'Ana', 'Luis', 'Rosa', 'Carmen', 'Pedro', 'Julia', 'Miguel', 'Lucía', 'José', 'Elena', 'Fernando', 'Diana', 'Roberto', 'Paola', 'Andrés', 'Patricia', 'Daniel', 'Mónica', 'Ricardo', 'Silvia', 'Javier', 'Teresa', 'Martín', 'Gloria', 'César', 'Verónica', 'Hugo'];
        $apellidos = ['Gonzales Díaz', 'Pérez Silva', 'Rodríguez Vega', 'García Flores', 'Sánchez Torres', 'Romero Castro', 'Flores Mendoza', 'Fernández Ruiz', 'Díaz Castillo', 'Torres Rojas', 'Vásquez Vargas', 'Rojas Quispe', 'Gómez Huamán', 'López Chávez', 'Ramírez Ramos', 'Cruzado León', 'Medina Peña', 'Herrera Cruz', 'Paredes Muñoz', 'Salazar Ortiz', 'Reyes Espinoza', 'Cabrera Ríos', 'Gutiérrez Ríos', 'Chávez Gómez', 'Mendoza Pérez', 'Quispe López', 'Ríos Ramírez', 'Navarro Castro', 'Pinto Flores'];
        $direcciones = ['Av. Los Incas 120', 'Calle Machupicchu 450', 'Av. Imperio 789', 'Av. Chinchaysuyo 230', 'Calle Huáscar 540', 'Av. Pachacútec 890', 'Calle Atahualpa 340', 'Av. Víctor Raúl Haya de la Torre 1200', 'Calle Las Ñustas 560', 'Av. Miguel Grau 345', 'Av. Unión 789', 'Av. Amauta 234', 'Av. La República 567', 'Av. Los Andes 345', 'Calle Cahuide 123', 'Calle Ollantaytambo 876', 'Av. Gran Chimú 234', 'Av. Yahuar Huaca 112', 'Calle Manco Cápac 334', 'Av. Lloque Yupanqui 980', 'Calle Sinchi Roca 550', 'Calle Mayta Cápac 220', 'Av. Cápac Yupanqui 333', 'Calle Túpac Yupanqui 111', 'Av. Huayna Cápac 222', 'Calle Yabar Huacac 333', 'Av. Los Conquistadores 444', 'Av. Antártida 555', 'Av. Grau 666'];

        for ($i = 0; $i < 29; $i++) {
            $emailName = \Illuminate\Support\Str::slug($nombres[$i] . ' ' . explode(' ', $apellidos[$i])[0], '.');
            $citizens[] = [
                'name'      => $nombres[$i],
                'apellidos' => $apellidos[$i],
                'email'     => $emailName . '@gmail.com',
                'password'  => Hash::make('ciudadano123'),
                'dni'       => (string) rand(10000000, 99999999),
                'domicilio' => $direcciones[$i] . ', Distrito de La Victoria',
            ];
        }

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

        // Añadir 4 controles municipales extra (reales)
        $nombresControl = ['Oscar', 'Maribel', 'Diego', 'Valeria'];
        $apellidosControl = ['Ramírez López', 'Castañeda Pérez', 'Guzmán Dávila', 'Silva Ríos'];
        $direccionesControl = ['Urb. Patazca 123', 'Av. Santa Victoria 567', 'Calle Manuel Arteaga 234', 'Av. Luis Gonzales 1050'];

        // Dominios personales variados para los 4 extra (solo Jorge Luis usa @uss.edu.pe)
        $dominiosControl = ['@gmail.com', '@hotmail.com', '@outlook.com', '@gmail.com'];

        for ($i = 0; $i < 4; $i++) {
            $emailName = \Illuminate\Support\Str::slug($nombresControl[$i] . ' ' . explode(' ', $apellidosControl[$i])[0], '.');
            $controlUsers[] = [
                'name'      => $nombresControl[$i],
                'apellidos' => $apellidosControl[$i],
                'email'     => $emailName . $dominiosControl[$i],
                'password'  => Hash::make('control123'),
                'dni'       => (string) rand(10000000, 99999999),
                'domicilio' => $direccionesControl[$i] . ', Distrito de La Victoria',
            ];
        }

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
                'email'     => 'oficial1@serenazgo.gob.pe',
                'password'  => Hash::make('serenazgo123'),
                'dni'       => '20304050',
                'domicilio' => 'Av. Pedro Ruiz 780, Distrito de La Victoria',
            ],
        ];

        // Añadir 4 serenos extra (reales)
        $nombresSerenos = ['Héctor', 'Luis', 'Víctor', 'Alejandro'];
        $apellidosSerenos = ['Villegas Ruiz', 'Salinas Soto', 'Campos Núñez', 'Zavala Mora'];
        $direccionesSerenos = ['Urb. Los Libertadores 142', 'Av. José Leonardo Ortiz 210', 'P.J. San Antonio 502', 'Urb. Villarreal 890'];

        for ($i = 0; $i < 4; $i++) {
            $emailName = \Illuminate\Support\Str::slug($nombresSerenos[$i] . ' ' . explode(' ', $apellidosSerenos[$i])[0], '.');
            $serenazgoUsers[] = [
                'name'      => $nombresSerenos[$i],
                'apellidos' => $apellidosSerenos[$i],
                'email'     => $emailName . '@serenazgo.gob.pe',
                'password'  => Hash::make('serenazgo123'),
                'dni'       => (string) rand(10000000, 99999999),
                'domicilio' => $direccionesSerenos[$i] . ', Distrito de La Victoria',
            ];
        }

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
        
        $this->command->info('── CUENTAS PRINCIPALES ──');
        $this->command->info('   Ciudadano      : juan.perez@outlook.com / ciudadano123');
        $this->command->info('   Control Mun.   : pperedaj@uss.edu.pe / control123');
        $this->command->info('   Serenazgo      : oficial1@serenazgo.gob.pe / serenazgo123');
        $this->command->info('');

        $this->command->info('── SERENAZGOS EXTRA (serenazgo123) ──');
        foreach ($serenazgoUsers as $index => $u) {
            if ($index > 0) $this->command->info('   - ' . $u['email']);
        }
        $this->command->info('');

        $this->command->info('── CONTROL MUNICIPAL EXTRA (control123) ──');
        foreach ($controlUsers as $index => $u) {
            if ($index > 0) $this->command->info('   - ' . $u['email']);
        }
        $this->command->info('');

        $this->command->info('── CIUDADANOS EXTRA (ciudadano123) ──');
        foreach ($citizens as $index => $u) {
            if ($index > 0 && $index <= 10) $this->command->info('   - ' . $u['email']);
        }
        $this->command->info('   ... (y 19 ciudadanos más)');
        $this->command->info('');
    }
}
