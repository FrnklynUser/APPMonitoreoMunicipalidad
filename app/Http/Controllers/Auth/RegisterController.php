<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    /**
     * Show the registration form
     */
    public function showRegistrationForm()
    {
        return view('paginas.auth.register');
    }

    /**
     * Handle a registration request for the application
     */
    public function register(Request $request)
    {
        $validator = $this->validator($request->all());

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            // Get the first error message
            $firstError = collect($validator->errors()->messages())->flatten()->first();
            
            return redirect()->route('register')
                ->with('status', 'error')
                ->with('message', $firstError)
                ->withInput();
        }

        $user = $this->create($validator->validated());

        return redirect()->route('register')
            ->with('status', 'success')
            ->with('message', '¡Cuenta creada exitosamente! Ahora puedes iniciar sesión.');
    }

    /**
     * Get a validator for an incoming registration request
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'apellidos' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users', 'ends_with:.pe,.com,.org'],
            'dni' => ['required', 'string', 'size:8', 'regex:/^[0-9]{8}$/', 'unique:users'],
            'domicilio' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'name.max' => 'El nombre no puede exceder 255 caracteres.',
            'apellidos.max' => 'Los apellidos no pueden exceder 255 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingrese un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'email.ends_with' => 'El correo debe ser de dominio peruano (.pe) o institucional.',
            'dni.required' => 'El DNI es obligatorio.',
            'dni.size' => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.regex' => 'El DNI debe contener solo números.',
            'dni.unique' => 'Este DNI ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',    
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);
    }

    /**
     * Create a new user instance after a valid registration
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'apellidos' => $data['apellidos'],
            'dni' => $data['dni'],
            'email' => $data['email'],
            'domicilio' => $data['domicilio'] ?? null,
            'password' => Hash::make($data['password']),
            'rol' => 'ciudadano', // Ciudadanos se registran automáticamente como ciudadanos
            'email_verified_at' => now(),
        ]);
    }
}
