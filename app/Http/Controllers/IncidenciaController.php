<?php

namespace App\Http\Controllers;

use App\Models\Incidencia;
use App\Models\TipoIncidencia;
use App\Models\Unidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class IncidenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $incidencias = Incidencia::with(['tipoIncidencia', 'usuario'])->latest()->paginate(10);
        return view('paginas.incidencias.index', compact('incidencias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tiposIncidencia = TipoIncidencia::all();
        $unidades = Unidad::where('disponible', true)->get();
        return view('paginas.incidencias.create', compact('tiposIncidencia', 'unidades'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tipo_incidencia_id' => 'required|exists:tipos_incidencias,id',
            'descripcion' => 'required|string',
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric',
            'precision_gps' => 'required|in:alta,media,baja',
            'tipo_usuario' => 'required|string',
            'codigo_usuario' => 'required|string',
        ]);

        $codigoIncidencia = 'INC-' . date('Ymd') . '-' . str_pad(Incidencia::count() + 1, 4, '0', STR_PAD_LEFT);

        $incidencia = Incidencia::create([
            'codigo_incidencia' => $codigoIncidencia,
            'tipo_incidencia_id' => $request->tipo_incidencia_id,
            'descripcion' => $request->descripcion,
            'latitud' => $request->latitud,
            'longitud' => $request->longitud,
            'precision_gps' => $request->precision_gps,
            'tipo_usuario' => $request->tipo_usuario,
            'codigo_usuario' => $request->codigo_usuario,
            'estado' => 'pendiente',
            'fecha_registro' => now(),
            'usuario_id' => Auth::id(),
        ]);

        return redirect()->route('incidencias.show', $incidencia->id)->with('success', 'Incidente registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Incidencia $incidencia)
    {
        $incidencia->load(['tipoIncidencia', 'usuario', 'asignaciones.usuarioRegistro', 'asignaciones.unidad', 'evidencias']);
        return view('paginas.incidencias.show', compact('incidencia'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Incidencia $incidencia)
    {
        $tiposIncidencia = TipoIncidencia::all();
        $unidades = Unidad::where('disponible', true)->get();
        return view('paginas.incidencias.edit', compact('incidencia', 'tiposIncidencia', 'unidades'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Incidencia $incidencia)
    {
        $request->validate([
            'tipo_incidencia_id' => 'required|exists:tipos_incidencias,id',
            'descripcion' => 'required|string',
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric',
            'precision_gps' => 'required|in:alta,media,baja',
            'estado' => 'required|in:pendiente,asignado,en_proceso,atendido,no_procede,cerrado',
        ]);

        $incidencia->update([
            'tipo_incidencia_id' => $request->tipo_incidencia_id,
            'descripcion' => $request->descripcion,
            'latitud' => $request->latitud,
            'longitud' => $request->longitud,
            'precision_gps' => $request->precision_gps,
            'estado' => $request->estado,
        ]);

        return redirect()->route('incidencias.show', $incidencia->id)->with('success', 'Incidente actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Incidencia $incidencia)
    {
        $incidencia->delete();
        return redirect()->route('incidencias.index')->with('success', 'Incidente eliminado correctamente.');
    }
}