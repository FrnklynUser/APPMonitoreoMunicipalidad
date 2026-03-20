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

        return view('paginas.control-municipal.usuarios.create');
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
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'apellidos' => $validated['apellidos'] ?? null,
            'dni' => $validated['dni'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'rol' => $validated['rol'],
        ]);

        return redirect()->route('control-municipal.usuarios.index')
            ->with('success', 'Usuario creado correctamente.');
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

        return view('paginas.control-municipal.usuarios.edit', compact('usuario'));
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

        return redirect()->route('control-municipal.usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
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
            return redirect()->route('control-municipal.usuarios.index')
                ->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $usuario->delete();

        return redirect()->route('control-municipal.usuarios.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}
