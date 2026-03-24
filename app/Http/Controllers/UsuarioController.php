<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Solo usuarios de tipo control_municipal pueden acceder
        if (auth()->user()->rol !== 'control_municipal') {
            abort(403, 'Acceso denegado');
        }

        $query = User::whereIn('rol', ['control_municipal', 'serenazgo']);
        
        // Búsqueda simple
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('dni', 'like', "%{$search}%");
            });
        }
        
        $usuarios = $query->paginate(10);
        
        return view('paginas.control-municipal.usuarios.index', compact('usuarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->rol !== 'control_municipal') {
            abort(403, 'Acceso denegado');
        }

        $unidades = \App\Models\Unidad::all();
        return view('paginas.control-municipal.usuarios.create', compact('unidades'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (auth()->user()->rol !== 'control_municipal') {
            abort(403, 'Acceso denegado');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'apellidos' => 'nullable|string|max:255',
            'dni' => 'required|string|size:8|unique:users,dni',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'rol' => ['required', Rule::in(['control_municipal', 'serenazgo'])],
            'unidad_id' => 'nullable|exists:unidades,id',
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'dni.required' => 'El DNI es obligatorio.',
            'dni.size' => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique' => 'Este DNI ya está registrado en el sistema.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingrese un formato de correo válido.',
            'email.unique' => 'Este correo electrónico ya está en uso.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'rol.required' => 'Debe seleccionar un tipo de usuario.',
            'unidad_id.exists' => 'La unidad seleccionada no es válida.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'apellidos' => $validated['apellidos'] ?? null,
            'dni' => $validated['dni'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'rol' => $validated['rol'],
        ]);

        if ($user->rol === 'serenazgo' && !empty($validated['unidad_id'])) {
            \App\Models\Unidad::where('id', $validated['unidad_id'])->update(['usuario_id' => $user->id]);
        }

        return redirect()->back()->with([
            'success_modal' => 'Usuario creado correctamente.',
            'success_url' => route('control-municipal.usuarios.index')
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // No necesitamos vista show por ahora
        return redirect()->route('control-municipal.usuarios.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (auth()->user()->rol !== 'control_municipal') {
            abort(403, 'Acceso denegado');
        }

        $usuario = User::findOrFail($id);
        
        // Evitar que editen a un ciudadano desde este módulo si lo intentan por URL
        if ($usuario->rol === 'ciudadano') {
            abort(403, 'No se pueden editar ciudadanos desde este módulo');
        }

        $unidades = \App\Models\Unidad::all();
        $unidad_actual = $usuario->unidades()->first();

        return view('paginas.control-municipal.usuarios.edit', compact('usuario', 'unidades', 'unidad_actual'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (auth()->user()->rol !== 'control_municipal') {
            abort(403, 'Acceso denegado');
        }

        $usuario = User::findOrFail($id);

        if ($usuario->rol === 'ciudadano') {
            abort(403, 'No se pueden editar ciudadanos desde este módulo');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'apellidos' => 'nullable|string|max:255',
            'dni' => ['required', 'string', 'size:8', Rule::unique('users')->ignore($usuario->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($usuario->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'rol' => ['required', Rule::in(['control_municipal', 'serenazgo'])],
            'unidad_id' => 'nullable|exists:unidades,id',
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'dni.required' => 'El DNI es obligatorio.',
            'dni.size' => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique' => 'Este DNI ya está registrado por otro usuario.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingrese un formato de correo válido.',
            'email.unique' => 'Este correo electrónico ya está en uso.',
            'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
            'rol.required' => 'Debe seleccionar un tipo de usuario.',
        ]);

        $usuario->name = $validated['name'];
        if (isset($validated['apellidos'])) $usuario->apellidos = $validated['apellidos'];
        $usuario->dni = $validated['dni'];
        $usuario->email = $validated['email'];
        $usuario->rol = $validated['rol'];

        if (!empty($validated['password'])) {
            $usuario->password = Hash::make($validated['password']);
        }

        $usuario->save();

        if ($usuario->rol === 'serenazgo') {
            // Unassign all previous units for this user
            \App\Models\Unidad::where('usuario_id', $usuario->id)->update(['usuario_id' => null]);
            
            if (!empty($validated['unidad_id'])) {
                // Assign new unit
                \App\Models\Unidad::where('id', $validated['unidad_id'])->update(['usuario_id' => $usuario->id]);
            }
        } else {
            // Remove any assigned unit if role changed to control_municipal
            \App\Models\Unidad::where('usuario_id', $usuario->id)->update(['usuario_id' => null]);
        }

        return redirect()->back()->with([
            'success_modal' => 'Usuario actualizado correctamente.',
            'success_url' => route('control-municipal.usuarios.index')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (auth()->user()->rol !== 'control_municipal') {
            abort(403, 'Acceso denegado');
        }

        $usuario = User::findOrFail($id);

        if ($usuario->rol === 'ciudadano') {
            abort(403, 'No se pueden eliminar ciudadanos desde este módulo');
        }
        
        if ($usuario->id === auth()->id()) {
            return redirect()->back()
                ->with('error_modal', 'No puedes eliminar tu propio usuario.');
        }

        $usuario->delete();

        return redirect()->back()->with([
            'success_modal' => 'Usuario eliminado correctamente.',
            'success_url' => route('control-municipal.usuarios.index')
        ]);
    }
}
