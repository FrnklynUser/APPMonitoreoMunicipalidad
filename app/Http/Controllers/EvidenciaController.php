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
        $evidencias = Evidencia::whereHas('incidencia.asignaciones', function($query) use ($unidadIds) {
            $query->whereIn('unidad_id', $unidadIds);
        })->with(['incidencia.tipoIncidencia'])->latest()->paginate(10);
        return view('paginas.evidencias.index', compact('evidencias'));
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
        
        // Only show incidents assigned to user's units (distinct, ordered)
        $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');
        $incidencias = Incidencia::select('incidencias.*')
            ->whereHas('asignaciones', function($query) use ($unidadIds) {
                $query->whereIn('unidad_id', $unidadIds);
            })
            ->with('tipoIncidencia')
            ->orderBy('fecha_registro', 'desc')
            ->distinct()
            ->get();
        
        // ...existing code...
        
        return view('paginas.evidencias.create', compact('incidencias'));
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
            'tipo' => 'required|in:foto,video,audio,nota',
            'descripcion' => 'nullable|string',
            'archivo' => 'nullable|file|max:10240', // Max 10MB
        ]);

        $rutaArchivo = null;
        if ($request->hasFile('archivo')) {
            $rutaArchivo = $request->file('archivo')->store('evidencias', 'public');
        }

        $evidencia = Evidencia::create([
            'incidencia_id' => $request->incidencia_id,
            'tipo' => $request->tipo,
            'ruta_archivo' => $rutaArchivo,
            'descripcion' => $request->descripcion,
            'fecha_registro' => now(),
        ]);

        return redirect()->route('serenazgo.evidencias.show', $evidencia->id)->with('success', 'Evidencia registrada correctamente.');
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
        
        $request->validate([
            'incidencia_id' => 'required|exists:incidencias,id',
            'tipo' => 'required|in:foto,video,audio,nota',
            'descripcion' => 'nullable|string',
        ]);

        $rutaArchivo = $evidencia->ruta_archivo;
        if ($request->hasFile('archivo')) {
            // Delete old file if exists
            if ($evidencia->ruta_archivo) {
                Storage::disk('public')->delete($evidencia->ruta_archivo);
            }
            $rutaArchivo = $request->file('archivo')->store('evidencias', 'public');
        }

        $evidencia->update([
            'incidencia_id' => $request->incidencia_id,
            'tipo' => $request->tipo,
            'ruta_archivo' => $rutaArchivo,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('serenazgo.evidencias.show', $evidencia->id)->with('success', 'Evidencia actualizada correctamente.');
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
        
        $evidencia->delete();
        return redirect()->route('serenazgo.evidencias.index')->with('success', 'Evidencia eliminada correctamente.');
    }
}