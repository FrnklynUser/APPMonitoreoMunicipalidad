<?php

namespace App\Http\Controllers;

use App\Models\Evidencia;
use App\Models\Incidencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EvidenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $evidencias = Evidencia::with(['incidencia'])->latest()->paginate(10);
        return view('paginas.evidencias.index', compact('evidencias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $incidencias = Incidencia::all();
        return view('paginas.evidencias.create', compact('incidencias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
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

        return redirect()->route('evidencias.show', $evidencia->id)->with('success', 'Evidencia registrada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Evidencia $evidencia)
    {
        $evidencia->load(['incidencia.tipoIncidencia']);
        return view('paginas.evidencias.show', compact('evidencia'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Evidencia $evidencia)
    {
        $incidencias = Incidencia::all();
        return view('paginas.evidencias.edit', compact('evidencia', 'incidencias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Evidencia $evidencia)
    {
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

        return redirect()->route('evidencias.show', $evidencia->id)->with('success', 'Evidencia actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Evidencia $evidencia)
    {
        // Delete file if exists
        if ($evidencia->ruta_archivo) {
            Storage::disk('public')->delete($evidencia->ruta_archivo);
        }
        
        $evidencia->delete();
        return redirect()->route('evidencias.index')->with('success', 'Evidencia eliminada correctamente.');
    }
}