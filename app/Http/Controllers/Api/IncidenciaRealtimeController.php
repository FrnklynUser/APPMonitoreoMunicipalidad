<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Incidencia;
use Illuminate\Http\Request;

class IncidenciaRealtimeController extends Controller
{
    /**
     * Revisa si hay incidencias nuevas no notificadas para el control municipal.
     */
    public function checkPending(Request $request)
    {
        $user = $request->user();
        
        // Solo usuarios de control municipal pueden recibir estas notificaciones
        if ($user->rol !== 'control_municipal') {
            return response()->json(['hasPending' => false]);
        }

        $incidencia = Incidencia::where('notificado_control', false)
            ->where('tipo_usuario', 'ciudadano')
            ->with(['tipoIncidencia', 'usuario'])
            ->latest('created_at')
            ->first();

        if ($incidencia) {
            return response()->json([
                'hasPending' => true,
                'incidencia' => [
                    'id' => $incidencia->id,
                    'codigo_incidencia' => $incidencia->codigo_incidencia,
                    'tipo' => $incidencia->tipoIncidencia->nombre ?? 'N/A',
                    'ubicacion' => $incidencia->zona_geografica ?? 'Ubicación no especificada',
                    'descripcion' => \Illuminate\Support\Str::limit($incidencia->descripcion, 80),
                    'fecha_registro' => $incidencia->fecha_registro->format('d/m/Y H:i'),
                    'ciudadano' => $incidencia->usuario->name ?? 'Ciudadano',
                ]
            ]);
        }

        return response()->json(['hasPending' => false]);
    }

    /**
     * Marca la incidencia como notificada al control municipal.
     */
    public function markAsNotified(Request $request, $id)
    {
        $incidencia = Incidencia::findOrFail($id);
        
        $incidencia->notificado_control = true;
        $incidencia->save();

        return response()->json([
            'success' => true,
            'incidencia_id' => $incidencia->id
        ]);
    }
}
