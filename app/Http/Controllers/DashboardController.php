<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Incidencia;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get statistics for the dashboard
        $totalIncidencias = Incidencia::count();
        $incidenciasActivas = Incidencia::whereIn('estado', ['pendiente', 'en_proceso'])->count();
        $incidenciasAsignadas = Incidencia::whereNotNull('unidad_asignada_id')->count();
        $incidenciasCerradas = Incidencia::where('estado', 'cerrado')->count();
        
        // Get recent incidents
        $incidenciasRecientes = Incidencia::orderBy('created_at', 'desc')->take(5)->get();
        
        return view('paginas.dashboard.index', compact(
            'totalIncidencias', 
            'incidenciasActivas', 
            'incidenciasAsignadas', 
            'incidenciasCerradas', 
            'incidenciasRecientes'
        ));
    }
}
