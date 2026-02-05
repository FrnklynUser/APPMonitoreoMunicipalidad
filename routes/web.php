<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas de autenticación
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', function () {
    return view('paginas.auth.register');
})->name('register');

// Rutas protegidas
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    // Ciudadano routes - can register and view their own incidents
    Route::prefix('ciudadano')->group(function () {
        Route::resource('incidencias', App\Http\Controllers\IncidenciaController::class)->only(['create', 'store']);
        Route::get('/incidencias', [App\Http\Controllers\IncidenciaController::class, 'misIncidencias'])->name('incidencias.mis');
    });
    
    // Control Municipal routes - can assign incidents to units and view all incidents
    Route::prefix('control-municipal')->group(function () {
        Route::resource('asignaciones', App\Http\Controllers\AsignacionController::class);
        Route::get('/incidencias', [App\Http\Controllers\IncidenciaController::class, 'index'])->name('control-municipal.incidencias.index');
        Route::get('/incidencias/{incidencia}', [App\Http\Controllers\IncidenciaController::class, 'show'])->name('control-municipal.incidencias.show');
    });
    
    // Serenazgo routes - can view assigned incidents and update status
    Route::prefix('serenazgo')->group(function () {
        Route::resource('evidencias', App\Http\Controllers\EvidenciaController::class);
        Route::get('/incidencias', [App\Http\Controllers\IncidenciaController::class, 'index'])->name('serenazgo.incidencias.index');
        Route::get('/incidencias/{incidencia}', [App\Http\Controllers\IncidenciaController::class, 'show'])->name('serenazgo.incidencias.show');
        Route::put('/incidencias/{incidencia}/actualizar-estado', [App\Http\Controllers\IncidenciaController::class, 'actualizarEstado'])->name('incidencias.actualizar_estado');
    });
});