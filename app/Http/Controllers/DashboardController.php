<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Incidencia;
use App\Models\Unidad;
use App\Models\TipoIncidencia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Get role-specific statistics
        if ($user->rol === 'ciudadano') {
            $baseQuery = Incidencia::where('usuario_id', $user->id);

            // Aplicar filtros (Refinar Mis Incidencias)
            if ($request->filled('estado')) {
                $baseQuery->where('estado', $request->estado);
            }
            if ($request->filled('tipo_incidencia_id')) {
                $baseQuery->where('tipo_incidencia_id', $request->tipo_incidencia_id);
            }
            if ($request->filled('fecha')) {
                $now = now();
                switch ($request->fecha) {
                    case 'hoy':
                        $baseQuery->whereDate('fecha_registro', $now->toDateString());
                        break;
                    case '7':
                        $baseQuery->where('fecha_registro', '>=', $now->copy()->subDays(7));
                        break;
                    case '30':
                        $baseQuery->where('fecha_registro', '>=', $now->copy()->subDays(30));
                        break;
                    case 'personalizado':
                        if ($request->filled('fecha_desde')) {
                            $baseQuery->whereDate('fecha_registro', '>=', $request->fecha_desde);
                        }
                        if ($request->filled('fecha_hasta')) {
                            $baseQuery->whereDate('fecha_registro', '<=', $request->fecha_hasta);
                        }
                        break;
                }
            }

            $totalIncidencias = (clone $baseQuery)->count();
            $incidenciasActivas = (clone $baseQuery)->whereIn('estado', ['pendiente', 'en_proceso'])->count();
            $incidenciasAsignadas = (clone $baseQuery)->whereHas('asignaciones')->count();
            $incidenciasCerradas = (clone $baseQuery)->where('estado', 'cerrado')->count();

            $incidenciasRecientes = $baseQuery->with(['tipoIncidencia', 'asignaciones.unidad'])
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();

            $tiposIncidencia = TipoIncidencia::orderBy('nombre')->get();
            $unidades = collect();
            $unidadesDisponibles = 0;
            $unidadesOcupadas = 0;
            $unidadesFueraServicio = 0;
        } else {
            // Control Municipal and Serenazgo see all incidents
            $totalIncidencias = Incidencia::count();
            $incidenciasActivas = Incidencia::whereIn('estado', ['pendiente', 'en_proceso'])->count();
            $incidenciasAsignadas = Incidencia::whereHas('asignaciones')->count();
            $incidenciasCerradas = Incidencia::where('estado', 'cerrado')->count();
            
            // Get all recent incidents
            $incidenciasRecientes = Incidencia::with(['tipoIncidencia', 'usuario', 'asignaciones.unidad'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
                
            // Get available units for assignment
            $unidades = Unidad::where('disponible', true)->get();
            $unidadesDisponibles = $unidades->count();
            $unidadesOcupadas = Unidad::where('disponible', false)->count();
            $unidadesFueraServicio = Unidad::where('estado_actual', 'fuera_servicio')->count();
            $tiposIncidencia = collect();
        }

        return view('paginas.dashboard.index', compact(
            'totalIncidencias',
            'incidenciasActivas',
            'incidenciasAsignadas',
            'incidenciasCerradas',
            'incidenciasRecientes',
            'unidades',
            'unidadesDisponibles',
            'unidadesOcupadas',
            'unidadesFueraServicio',
            'tiposIncidencia'
        ));
    }
}
