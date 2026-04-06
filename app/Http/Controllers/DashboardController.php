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
        $userUnidadesFiltro = collect();

        // Get role-specific statistics
        if ($user->rol === 'ciudadano') {
            $baseQuery = Incidencia::where('usuario_id', $user->id);

            // Aplicar filtros (Refinar Mis Incidencias)
            if ($request->filled('estado')) {
                $estado = $request->estado;
                if ($estado === 'en_evaluacion') {
                    $baseQuery->whereIn('estado', ['pendiente', 'en_evaluacion']);
                } elseif ($estado === 'en_proceso') {
                    $baseQuery->whereIn('estado', ['asignado', 'en_proceso']);
                } elseif ($estado === 'resuelto') {
                    $baseQuery->whereIn('estado', ['atendido', 'cerrado', 'no_procede']);
                } else {
                    $baseQuery->where('estado', $estado);
                }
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

            $queryForStats = Incidencia::where('usuario_id', $user->id);
            $totalIncidencias = (clone $queryForStats)->count();
            $incidenciasActivas = (clone $queryForStats)->whereIn('estado', ['pendiente', 'en_evaluacion'])->count();
            $incidenciasAsignadas = (clone $queryForStats)->whereIn('estado', ['asignado', 'en_proceso'])->count();
            $incidenciasCerradas = (clone $queryForStats)->whereIn('estado', ['atendido', 'cerrado', 'no_procede'])->count();

            $incidenciasRecientes = $baseQuery->with(['tipoIncidencia', 'asignaciones.unidad'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            $tiposIncidencia = TipoIncidencia::orderBy('nombre')->get();
            $unidades = collect();
            $unidadesDisponibles = 0;
            $unidadesOcupadas = 0;
            $unidadesFueraServicio = 0;
        } elseif ($user->rol === 'control_municipal') {
            // Control municipal logic with management filters
            $query = Incidencia::with(['tipoIncidencia', 'usuario', 'asignaciones.unidad', 'evidencias']);

            // Apply Management Filters
            if ($request->filled('estado')) {
                if ($request->estado === 'pendiente') {
                    $query->where('estado', 'pendiente');
                } elseif ($request->estado === 'en_proceso') {
                    $query->where('estado', 'en_proceso');
                } elseif ($request->estado === 'atendido' || $request->estado === 'cerrado' || $request->estado === 'no_procede') {
                    $query->whereIn('estado', ['atendido', 'cerrado', 'no_procede']);
                } else {
                    // Handle other states if needed
                    $query->where('estado', $request->estado);
                }
            }

            if ($request->filled('tipo_incidencia_id')) {
                $query->where('tipo_incidencia_id', $request->tipo_incidencia_id);
            }

            if ($request->filled('prioridad')) {
                $query->where('prioridad', $request->prioridad);
            }


            if ($request->filled('reportante')) {
                $search = $request->reportante;
                $query->whereHas('usuario', function($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                      ->orWhere('dni', 'like', "%$search%");
                });
            }

            if ($request->filled('fecha')) {
                switch ($request->fecha) {
                    case 'hoy':
                        $query->whereDate('fecha_registro', today());
                        break;
                    case 'semana':
                        $query->whereBetween('fecha_registro', [now()->startOfWeek(), now()->endOfWeek()]);
                        break;
                    case 'mes':
                        $query->whereMonth('fecha_registro', now()->month);
                        break;
                }
            }

            // Paginated list for dashboard
            $incidenciasRecientes = $query->latest()->paginate(10)->withQueryString();

            $totalIncidencias = Incidencia::count();
            $incidenciasActivas = Incidencia::whereIn('estado', ['pendiente', 'en_evaluacion'])->count(); // Pendientes de Revisión/Evaluación
            $incidenciasAsignadas = Incidencia::whereIn('estado', ['asignado', 'en_proceso'])->count(); // Derivadas/En Intervención
            $incidenciasCerradas = Incidencia::whereIn('estado', ['atendido', 'no_procede', 'cerrado', 'finalizado'])->count();

            $todasLasUnidades = Unidad::with('usuario')->orderBy('disponible', 'desc')->get();
            $unidadesDisponibles = $todasLasUnidades->where('disponible', true)->count();
            $unidadesOcupadas = $todasLasUnidades->where('disponible', false)->count();
            $unidadesFueraServicio = Unidad::where('estado_actual', 'fuera_servicio')->count();
            $unidades = $todasLasUnidades;
            
            $tiposIncidencia = TipoIncidencia::orderBy('nombre')->get();
        } else {
            // Serenazgo - Panel Operativo de Atención
            $userUnidades = auth()->user()->unidades;
            $userUnitIds = $userUnidades->pluck('id');

            if ($userUnitIds->isEmpty()) {
                // If no unit assigned, show empty dashboard
                $totalIncidencias = 0;
                $incidenciasActivas = 0;
                $incidenciasAsignadas = 0;
                $incidenciasCerradas = 0;
                $incidenciasRecientes = collect()->paginate(10);
            } else {
                // Filter incidents by assigned units
                $query = Incidencia::with(['tipoIncidencia', 'asignaciones', 'evidencias'])
                    ->whereHas('asignaciones', function ($q) use ($userUnitIds) {
                        $q->whereIn('unidad_id', $userUnitIds);
                    });

                // Filtro: Estado
                if ($request->filled('estado')) {
                    $estado = $request->estado;
                    if ($estado === 'asignado') {
                        $query->whereHas('asignaciones', function ($q) use ($userUnitIds) {
                            $q->whereIn('unidad_id', $userUnitIds)->where('estado_actual', 'asignado');
                        });
                    } elseif ($estado === 'en_proceso') {
                        $query->whereHas('asignaciones', function ($q) use ($userUnitIds) {
                            $q->whereIn('unidad_id', $userUnitIds)->where('estado_actual', 'en_proceso');
                        });
                    } elseif ($estado === 'atendido') {
                        $query->whereHas('asignaciones', function ($q) use ($userUnitIds) {
                            $q->whereIn('unidad_id', $userUnitIds)->whereIn('estado_actual', ['finalizado', 'atendido']);
                        });
                    }
                }

                // Filtro: Fecha de Asignación
                if ($request->filled('fecha_asignacion')) {
                    switch ($request->fecha_asignacion) {
                        case 'hoy':
                            $query->whereHas('asignaciones', function ($q) {
                                $q->whereDate('fecha_asignacion', today());
                            });
                            break;
                        case '3dias':
                            $query->whereHas('asignaciones', function ($q) {
                                $q->where('fecha_asignacion', '>=', now()->subDays(3));
                            });
                            break;
                        case 'personalizado':
                            if ($request->filled('fecha_desde')) {
                                $query->whereHas('asignaciones', function ($q) use ($request) {
                                    $q->whereDate('fecha_asignacion', '>=', $request->fecha_desde);
                                });
                            }
                            if ($request->filled('fecha_hasta')) {
                                $query->whereHas('asignaciones', function ($q) use ($request) {
                                    $q->whereDate('fecha_asignacion', '<=', $request->fecha_hasta);
                                });
                            }
                            break;
                    }
                }

                // Filtro: Tipo de Incidencia
                if ($request->filled('tipo_incidencia_id')) {
                    $query->where('tipo_incidencia_id', $request->tipo_incidencia_id);
                }

                // Filtro: Unidad de Intervención (Reemplaza al anterior Área)
                if ($request->filled('unidad_id')) {
                    $query->whereHas('asignaciones', function ($q) use ($request) {
                        $q->where('unidad_id', $request->unidad_id);
                    });
                }

                $incidenciasRecientes = $query->latest()->paginate(10)->withQueryString();

                // Calculate total counts for cards (always show overall stats, not filtered)
                $totalIncidencias = Incidencia::whereHas('asignaciones', function ($q) use ($userUnitIds) {
                    $q->whereIn('unidad_id', $userUnitIds);
                })->count();
                $incidenciasActivas = Incidencia::whereHas('asignaciones', function ($q) use ($userUnitIds) {
                    $q->whereIn('unidad_id', $userUnitIds)->where('estado_actual', 'asignado');
                })->count(); // Pendientes
                $incidenciasAsignadas = Incidencia::whereHas('asignaciones', function ($q) use ($userUnitIds) {
                    $q->whereIn('unidad_id', $userUnitIds)->where('estado_actual', 'en_proceso');
                })->count(); // En Intervención
                $incidenciasCerradas = Incidencia::whereHas('asignaciones', function ($q) use ($userUnitIds) {
                    $q->whereIn('unidad_id', $userUnitIds)->whereIn('estado_actual', ['finalizado', 'atendido', 'cerrado']);
                })->count(); // Atendidas Hoy
            }

            $unidades = Unidad::where('disponible', true)->get();
            $unidadesDisponibles = $unidades->count();
            $unidadesOcupadas = Unidad::where('disponible', false)->count();
            $unidadesFueraServicio = Unidad::where('estado_actual', 'fuera_servicio')->count();
            $tiposIncidencia = TipoIncidencia::orderBy('nombre')->get();
            
            // Unidades específicas asignadas al usuario para el filtro operativo
            $userUnidadesFiltro = $userUnidades;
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
            'tiposIncidencia',
            'userUnidadesFiltro'
        ));
    }
}
