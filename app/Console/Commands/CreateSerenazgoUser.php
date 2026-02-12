<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Unidad;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateSerenazgoUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:serenazgo-user {name} {email} {password} {unidad_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new Serenazgo user account and optionally assign to unit';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $email = $this->argument('email');
        $password = $this->argument('password');
        $unidadId = $this->argument('unidad_id');

        // Validate input
        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            $this->error('Validation failed:');
            foreach ($validator->errors()->all() as $error) {
                $this->error('- ' . $error);
            }
            return 1;
        }

        // Validate unidad if provided
        if ($unidadId) {
            $unidad = Unidad::find($unidadId);
            if (!$unidad) {
                $this->error("Unit with ID {$unidadId} not found");
                return 1;
            }
            if (!$unidad->disponible) {
                $this->error("Unit {$unidad->nombre} is not available");
                return 1;
            }
        }

        try {
            $userData = [
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'rol' => 'serenazgo',
                'email_verified_at' => now(),
            ];

            $user = User::create($userData);

            // Assign to unit if provided
            if ($unidadId) {
                $unidad = Unidad::find($unidadId);
                $unidad->update([
                    'usuario_id' => $user->id,
                    'disponible' => false,
                ]);
                $this->info("Assigned to unit: {$unidad->nombre}");
            }

            $this->info("✅ Serenazgo user created successfully!");
            $this->info("Name: {$user->name}");
            $this->info("Email: {$user->email}");
            $this->info("Role: {$user->rol}");
            
            return 0;
        } catch (\Exception $e) {
            $this->error("Failed to create user: " . $e->getMessage());
            return 1;
        }
    }
}
