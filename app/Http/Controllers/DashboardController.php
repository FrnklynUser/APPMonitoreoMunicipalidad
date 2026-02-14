<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Incidencia;
use App\Models\Unidad;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get role-specific statistics
        if ($user->rol === 'ciudadano') {
            // Citizens only see their own incidents
            $totalIncidencias = Incidencia::where('usuario_id', $user->id)->count();
            $incidenciasActivas = Incidencia::where('usuario_id', $user->id)
                ->whereIn('estado', ['pendiente', 'en_proceso'])
                ->count();
            $incidenciasAsignadas = Incidencia::where('usuario_id', $user->id)
                ->whereHas('asignaciones')
                ->count();
            $incidenciasCerradas = Incidencia::where('usuario_id', $user->id)
                ->where('estado', 'cerrado')
                ->count();
            
            // Get citizen's recent incidents only
            $incidenciasRecientes = Incidencia::where('usuario_id', $user->id)
                ->with(['tipoIncidencia', 'asignaciones.unidad'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
                
            // Initialize unit variables for citizens (not used but needed for compact)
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
            'unidadesFueraServicio'
        ));
    }
}
