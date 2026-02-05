<?php

namespace App\Http\Controllers;

use App\Models\Asignacion;
use App\Models\Incidencia;
use App\Models\Unidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AsignacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Asignacion::class);
        $user = Auth::user();
        
        // Only control municipal users can access assignments
        if ($user->rol !== 'control_municipal') {
            abort(403, 'Acceso no autorizado');
        }
        
        $asignaciones = Asignacion::with(['incidencia.tipoIncidencia', 'unidad', 'usuarioRegistro'])->latest()->paginate(10);
        return view('paginas.asignaciones.index', compact('asignaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Asignacion::class);
        $incidencias = Incidencia::where('estado', 'pendiente')->get();
        $unidades = Unidad::where('disponible', true)->get();
        return view('paginas.asignaciones.create', compact('incidencias', 'unidades'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Asignacion::class);
        $user = Auth::user();
        
        // Only control municipal users can create assignments
        if ($user->rol !== 'control_municipal') {
            abort(403, 'Acceso no autorizado');
        }
        
        $request->validate([
            'incidencia_id' => 'required|exists:incidencias,id',
            'unidad_id' => 'required|exists:unidades,id',
            'mensaje' => 'nullable|string',
        ]);

        $asignacion = Asignacion::create([
            'incidencia_id' => $request->incidencia_id,
            'unidad_id' => $request->unidad_id,
            'usuario_registro_id' => Auth::id(),
            'mensaje' => $request->mensaje ?? '',
            'fecha_asignacion' => now(),
            'hora_asignacion' => now(),
            'estado_actual' => 'asignado',
            'linea_tiempo' => [
                'registro' => now()->toISOString(),
                'asignacion' => now()->toISOString(),
            ],
        ]);

        // Update incident status to 'asignado'
        $incidencia = Incidencia::find($request->incidencia_id);
        $incidencia->update(['estado' => 'asignado']);

        return redirect()->route('asignaciones.show', $asignacion->id)->with('success', 'Asignación creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Asignacion $asignacion)
    {
        $this->authorize('view', $asignacion);
        $user = Auth::user();
        
        // Only control municipal users can access assignments
        if ($user->rol !== 'control_municipal') {
            abort(403, 'Acceso no autorizado');
        }
        
        $asignacion->load(['incidencia.tipoIncidencia', 'unidad', 'usuarioRegistro']);
        return view('paginas.asignaciones.show', compact('asignacion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Asignacion $asignacion)
    {
        $this->authorize('update', $asignacion);
        $incidencias = Incidencia::all();
        $unidades = Unidad::all();
        return view('paginas.asignaciones.edit', compact('asignacion', 'incidencias', 'unidades'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Asignacion $asignacion)
    {
        $this->authorize('update', $asignacion);
        $request->validate([
            'unidad_id' => 'required|exists:unidades,id',
            'estado_actual' => 'required|in:asignado,en_proceso,atendido,no_procede,cerrado',
        ]);

        $asignacion->update([
            'unidad_id' => $request->unidad_id,
            'estado_actual' => $request->estado_actual,
            'mensaje' => $request->mensaje ?? $asignacion->mensaje,
        ]);

        // Update the incident status as well
        $asignacion->incidencia->update(['estado' => $request->estado_actual]);

        return redirect()->route('asignaciones.show', $asignacion->id)->with('success', 'Asignación actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asignacion $asignacion)
    {
        $this->authorize('delete', $asignacion);
        $asignacion->delete();
        return redirect()->route('asignaciones.index')->with('success', 'Asignación eliminada correctamente.');
    }
}