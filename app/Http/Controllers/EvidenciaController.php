<?php

namespace App\Http\Controllers;

use App\Models\Evidencia;
use App\Models\Incidencia;
use App\Models\Unidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EvidenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Evidencia::class);
        $user = Auth::user();

        // Only serenazgo users can access evidence
        if ($user->rol !== 'serenazgo') {
            abort(403, 'Acceso no autorizado');
        }

        $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');

        // Show ALL incidents assigned to user's units with evidence status
        $incidencias = Incidencia::select('incidencias.*')
            ->whereHas('asignaciones', function($query) use ($unidadIds) {
                $query->whereIn('unidad_id', $unidadIds);
            })
            ->with(['tipoIncidencia', 'asignaciones', 'evidencias'])
            ->orderBy('fecha_registro', 'desc')
            ->paginate(10);

        return view('paginas.evidencias.index', compact('incidencias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Evidencia::class);
        $user = Auth::user();
        
        // Only serenazgo users can create evidence
        if ($user->rol !== 'serenazgo') {
            abort(403, 'Acceso no autorizado');
        }
        
        // Get user's units
        $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');
        
        // If user has no units assigned, show empty list
        if ($unidadIds->isEmpty()) {
            $incidencias = collect();
        } else {
            // Show ALL incidents assigned to user's units (in any state)
            // Including: pendiente, asignado, en_proceso, atendido, cerrado
            $incidencias = Incidencia::select('incidencias.*')
                ->whereHas('asignaciones', function($query) use ($unidadIds) {
                    $query->whereIn('unidad_id', $unidadIds);
                })
                ->with('tipoIncidencia')
                ->orderBy('fecha_registro', 'desc')
                ->distinct()
                ->get();
        }
        
        // Get pre-selected incident from URL parameter
        $incidenciaIdSeleccionada = request('incidencia_id');
        
        return view('paginas.evidencias.create', compact('incidencias', 'incidenciaIdSeleccionada'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Evidencia::class);
        $user = Auth::user();
        
        // Only serenazgo users can create evidence
        if ($user->rol !== 'serenazgo') {
            abort(403, 'Acceso no autorizado');
        }
        
        $request->validate([
            'incidencia_id' => 'required|exists:incidencias,id',
            'tipo' => 'required|in:foto,video,nota',
            'descripcion' => 'required|string|min:10',
            'archivo' => 'nullable|file|max:10240', // Max 10MB
        ]);

        // Check if evidence already exists for this incident
        // Validar que no exista ya evidencia OPERATIVA para esta incidencia
        $existingEvidence = Evidencia::where('incidencia_id', $request->incidencia_id)
            ->whereNotNull('unidad_id')
            ->exists();
            
        if ($existingEvidence) {
            return redirect()->back()
                ->with('error_modal', 'Ya existe evidencia operativa registrada para esta incidencia. No se permiten registros duplicados.')
                ->withInput();
        }
        $user = Auth::user();
        $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');
        
        // Cargar la incidencia
        $incidencia = Incidencia::findOrFail($request->incidencia_id);
        
        // Verificar que la incidencia esté asignada a una de las unidades del serenazgo (en cualquier estado)
        $asignacion = $incidencia->asignaciones()
            ->whereIn('unidad_id', $unidadIds)
            ->first();
            
        if (!$asignacion) {
            return redirect()->back()
                ->with('error_modal', 'No puede registrar evidencia para esta incidencia. Solo puede agregar evidencia a incidencias asignadas a su unidad.')
                ->withInput();
        }

        $rutaArchivo = null;
        if ($request->hasFile('archivo')) {
            $rutaArchivo = $request->file('archivo')->store('evidencias', 'public');
        }

        $evidencia = Evidencia::create([
            'incidencia_id' => $request->incidencia_id,
            'usuario_id' => Auth::id(),
            'unidad_id' => $asignacion->unidad_id,
            'tipo' => $request->tipo,
            'ruta_archivo' => $rutaArchivo,
            'descripcion' => $request->descripcion,
            'fecha_registro' => now(),
        ]);

        // Al registrar evidencia, marcar la incidencia y la asignación como atendidas
        $incidencia->update([
            'estado'       => 'atendido',
            'fecha_cierre' => now(),
        ]);
        $asignacion->update(['estado_actual' => 'atendido']);
        
        // Liberar la unidad operacional para nuevas asignaciones
        if ($asignacion->unidad) {
            $asignacion->unidad->update(['disponible' => true]);
        }

        return redirect()->back()->with([
            'success_modal' => 'Evidencia registrada correctamente. La incidencia ha sido marcada como Atendida.',
            'success_url' => route('serenazgo.evidencias.show', $evidencia->id)
        ]);
    }

    public function storeCiudadano(Request $request, Incidencia $incidencia)
    {
        $user = Auth::user();
        if (!$user || $user->rol !== 'ciudadano' || $incidencia->usuario_id !== $user->id) {
            abort(403, 'Acceso no autorizado');
        }

        $request->validate([
            'tipo' => 'required|in:foto,video',
            'descripcion' => 'nullable|string|max:500',
            'archivo' => 'required|file|max:10240', // Max 10MB
        ]);

        $rutaArchivo = $request->file('archivo')->store('evidencias', 'public');

        Evidencia::create([
            'incidencia_id' => $incidencia->id,
            'usuario_id' => $user->id,
            'unidad_id' => null,
            'tipo' => $request->tipo,
            'ruta_archivo' => $rutaArchivo,
            'descripcion' => $request->descripcion,
            'fecha_registro' => now(),
        ]);

        return redirect()->route('ciudadano.incidencias.show', $incidencia->id)
            ->with('success', 'Evidencia cargada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Evidencia $evidencia)
    {
        $this->authorize('view', $evidencia);
        $user = Auth::user();
        
        // Only serenazgo users can access evidence
        if ($user->rol !== 'serenazgo') {
            abort(403, 'Acceso no autorizado');
        }
        
        // Ensure the evidence is related to an incident assigned to the user's unit
        $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');
        $isRelatedToUserUnit = $evidencia->incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->exists();
        
        if (!$isRelatedToUserUnit) {
            abort(403, 'Esta evidencia no está relacionada con incidentes asignados a sus unidades');
        }
        
        $evidencia->load(['incidencia.tipoIncidencia']);
        return view('paginas.evidencias.show', compact('evidencia'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Evidencia $evidencia)
    {
        $this->authorize('update', $evidencia);
        $user = Auth::user();
        
        // Only serenazgo users can access evidence
        if ($user->rol !== 'serenazgo') {
            abort(403, 'Acceso no autorizado');
        }
        
        // Ensure the evidence is related to an incident assigned to the user's unit
        $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');
        $isRelatedToUserUnit = $evidencia->incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->exists();
        
        if (!$isRelatedToUserUnit) {
            abort(403, 'Esta evidencia no está relacionada con incidentes asignados a sus unidades');
        }
        
        $incidencias = Incidencia::all();
        return view('paginas.evidencias.edit', compact('evidencia', 'incidencias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Evidencia $evidencia)
    {
        $this->authorize('update', $evidencia);
        $user = Auth::user();
        
        if (!in_array($user->rol, ['serenazgo', 'ciudadano'], true)) {
            abort(403, 'Acceso no autorizado');
        }

        if ($user->rol === 'serenazgo') {
            $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');
            $isRelatedToUserUnit = $evidencia->incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->exists();
            if (!$isRelatedToUserUnit) {
                abort(403, 'Esta evidencia no está relacionada con incidentes asignados a sus unidades');
            }
        }

        if ($user->rol === 'ciudadano') {
            if ($evidencia->incidencia->usuario_id !== $user->id) {
                abort(403, 'No puede modificar la evidencia de otra incidencia');
            }
            if ($evidencia->ruta_archivo) {
                abort(403, 'La evidencia ya tiene un archivo registrado y no puede modificarse desde esta vista');
            }
        }
        
        $request->validate([
            'incidencia_id' => 'required|exists:incidencias,id',
            'tipo' => 'required|in:foto,video,nota',
            'descripcion' => 'nullable|string',
            'archivo' => 'nullable|file|max:10240',
        ]);

        $rutaArchivo = $evidencia->ruta_archivo;
        if ($request->hasFile('archivo')) {
            if ($evidencia->ruta_archivo) {
                Storage::disk('public')->delete($evidencia->ruta_archivo);
            }
            $rutaArchivo = $request->file('archivo')->store('evidencias', 'public');
        }

        if (!$rutaArchivo) {
            return redirect()->back()->withErrors(['archivo' => 'Debe seleccionar un archivo para cargar la evidencia.']);
        }

        $evidencia->update([
            'incidencia_id' => $request->incidencia_id,
            'tipo' => $request->tipo,
            'ruta_archivo' => $rutaArchivo,
            'descripcion' => $request->descripcion,
        ]);

        $redirectRoute = $user->rol === 'serenazgo'
            ? route('serenazgo.evidencias.show', $evidencia->id)
            : route('ciudadano.incidencias.show', $evidencia->incidencia_id);

        return redirect($redirectRoute)->with('success', 'Evidencia cargada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Evidencia $evidencia)
    {
        $this->authorize('delete', $evidencia);
        $user = Auth::user();
        
        // Only serenazgo users can access evidence
        if ($user->rol !== 'serenazgo') {
            abort(403, 'Acceso no autorizado');
        }
        
        // Ensure the evidence is related to an incident assigned to the user's unit
        $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');
        $isRelatedToUserUnit = $evidencia->incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->exists();
        
        if (!$isRelatedToUserUnit) {
            abort(403, 'Esta evidencia no está relacionada con incidentes asignados a sus unidades');
        }
        
        // Delete file if exists
        if ($evidencia->ruta_archivo) {
            Storage::disk('public')->delete($evidencia->ruta_archivo);
        }
        
        $incidencia = $evidencia->incidencia;
        $evidencia->delete();

        // Si ya no quedan evidencias OPERATIVAS para esta incidencia, revertir el estado
        if ($incidencia->evidencias()->whereNotNull('unidad_id')->count() === 0) {
            $incidencia->update([
                'estado' => 'asignado',
                'fecha_cierre' => null
            ]);
            
            // Obtener la asignación activa y revertir su estado
            $asignacion = $incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->first();
            if ($asignacion) {
                $asignacion->update(['estado_actual' => 'asignado']);
                
                // La unidad sigue ocupada (asignada) aunque se haya eliminado la evidencia
                if ($asignacion->unidad) {
                    $asignacion->unidad->update(['disponible' => false]);
                }
            }
        }

        return redirect()->route('serenazgo.evidencias.index')->with('success', 'Evidencia eliminada correctamente. La incidencia ha vuelto a estado "En Proceso" por falta de sustento.');
    }
}