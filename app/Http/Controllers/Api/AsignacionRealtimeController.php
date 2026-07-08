<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asignacion;
use App\Models\Unidad;
use Illuminate\Http\Request;

class AsignacionRealtimeController extends Controller
{
    /**
     * Revisa si hay asignaciones pendientes para la unidad del sereno logueado.
     */
    public function checkPending(Request $request)
    {
        $user = $request->user();
        
        // Asumiendo que el sereno tiene una unidad asignada a él
        // Puedes ajustar la lógica para encontrar la unidad del sereno actual
        $unidad = Unidad::where('usuario_id', $user->id)->first();
        
        if (!$unidad) {
            return response()->json(['hasPending' => false]);
        }

        $asignacion = Asignacion::where('unidad_id', $unidad->id)
            ->where('recibido', false)
            ->whereHas('incidencia', function ($query) {
                $query->whereNotIn('estado', ['atendido', 'cerrado', 'no_procede']);
            })
            ->with(['incidencia.tipoIncidencia'])
            ->latest('created_at')
            ->first();

        if ($asignacion) {
            return response()->json([
                'hasPending' => true,
                'asignacion' => [
                    'id' => $asignacion->id,
                    'mensaje' => $asignacion->mensaje ?? 'Nueva incidencia asignada.',
                    'codigo_incidencia' => $asignacion->incidencia->codigo_incidencia,
                    'tipo' => $asignacion->incidencia->tipoIncidencia->nombre ?? 'N/A',
                    'ubicacion' => ($asignacion->incidencia->zona_geografica ?? 'Ubicación no especificada') . ($asignacion->incidencia->descripcion ? ' - ' . \Illuminate\Support\Str::limit($asignacion->incidencia->descripcion, 40) : ''),
                ]
            ]);
        }

        return response()->json(['hasPending' => false]);
    }

    /**
     * Marca la asignación como recibida.
     */
    public function markAsReceived(Request $request, $id)
    {
        $asignacion = Asignacion::findOrFail($id);
        
        $asignacion->recibido = true;
        $asignacion->fecha_recepcion = now();
        $asignacion->save();

        return response()->json([
            'success' => true,
            'incidencia_id' => $asignacion->incidencia_id
        ]);
    }
}
