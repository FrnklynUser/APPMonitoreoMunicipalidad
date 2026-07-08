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
        
        // Get all incidents with their assignments
        $incidencias = Incidencia::with(['tipoIncidencia', 'asignaciones.unidad', 'asignaciones.usuarioRegistro'])->latest()->paginate(10);
        
        return view('paginas.asignaciones.index', compact('incidencias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Asignacion::class);
        $incidencias = Incidencia::all();
        $unidades = Unidad::with('usuario')->orderBy('disponible', 'desc')->get();
        return view('paginas.asignaciones.create', compact('incidencias', 'unidades'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Asignacion::class);
        $user = Auth::user();
        
        $request->validate([
            'incidencia_id' => 'required|exists:incidencias,id',
            'unidad_id' => 'required|exists:unidades,id',
            'mensaje' => 'nullable|string',
        ]);

        // Validar que la incidencia no esté ya asignada
        $incidencia = Incidencia::find($request->incidencia_id);
        if ($incidencia->estado !== 'pendiente') {
            return redirect()->back()
                ->with('error_modal', 'Esta incidencia ya ha sido asignada o está en proceso. No se puede asignar nuevamente.')
                ->withInput();
        }

        // Validar que la unidad esté disponible
        $unidad = Unidad::find($request->unidad_id);
        if (!$unidad->disponible) {
            return redirect()->back()
                ->with('error_modal', 'La unidad seleccionada no está disponible.')
                ->withInput();
        }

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

        // Update incident status to 'asignado' and mark as notified to control municipal
        $incidencia->update([
            'estado' => 'asignado',
            'notificado_control' => true
        ]);
        
        // Mark unit as not available
        $unidad->update(['disponible' => false]);

        return redirect()->back()->with([
            'success_modal' => 'Asignación creada correctamente.',
            'success_url' => route('control-municipal.asignaciones.index')
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Asignacion $asignacion)
    {
        $this->authorize('view', $asignacion);
        $user = Auth::user();
        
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

        return redirect()->back()->with([
            'success_modal' => 'Asignación actualizada correctamente.',
            'success_url' => route('control-municipal.asignaciones.show', $asignacion->id)
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asignacion $asignacion)
    {
        $this->authorize('delete', $asignacion);
        $user = Auth::user();

        // Get the associated unit and incident
        $unidad = $asignacion->unidad;
        $incidencia = $asignacion->incidencia;

        // Delete the assignment
        $asignacion->delete();

        // Release the unit (make it available again)
        if ($unidad) {
            $unidad->update(['disponible' => true]);
        }

        // Change incident status back to 'pendiente' (pending) and mark as not notified
        if ($incidencia) {
            $incidencia->update([
                'estado' => 'pendiente',
                'notificado_control' => false
            ]);
        }

        return redirect()->back()->with([
            'success_modal' => 'Asignación anulada correctamente. La unidad ha sido liberada.',
            'success_url' => route('control-municipal.asignaciones.index')
        ]);
    }
}