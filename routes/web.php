<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Route to serve storage files
Route::get('/storage/{filename}', function ($filename) {
    $path = storage_path('app/public/' . $filename);
    if (!File::exists($path)) {
        abort(404);
    }
    return response()->file($path);
})->where('filename', '.*')->name('storage.serve');

// Rutas de autenticación
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

// Recuperación de Contraseña
Route::get('/forgot-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'reset'])->name('password.update');

// Rutas protegidas
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    // Ciudadano routes - can register and view their own incidents
    Route::prefix('ciudadano')->group(function () {
        Route::get('/incidencias/create', [App\Http\Controllers\IncidenciaController::class, 'create'])->name('ciudadano.incidencias.create');
        Route::post('/incidencias', [App\Http\Controllers\IncidenciaController::class, 'store'])->name('ciudadano.incidencias.store');
        Route::get('/incidencias', [App\Http\Controllers\IncidenciaController::class, 'misIncidencias'])->name('ciudadano.incidencias.index');
        Route::get('/incidencias/{incidencia}', [App\Http\Controllers\IncidenciaController::class, 'show'])->name('ciudadano.incidencias.show');
        Route::post('/incidencias/{incidencia}/evidencias', [App\Http\Controllers\EvidenciaController::class, 'storeCiudadano'])->name('ciudadano.incidencias.evidencias.store');
        Route::get('/incidencias/{incidencia}/edit', [App\Http\Controllers\IncidenciaController::class, 'edit'])->name('ciudadano.incidencias.edit');
        Route::put('/incidencias/{incidencia}', [App\Http\Controllers\IncidenciaController::class, 'update'])->name('ciudadano.incidencias.update');
        Route::delete('/incidencias/{incidencia}', [App\Http\Controllers\IncidenciaController::class, 'destroy'])->name('ciudadano.incidencias.destroy');
    });
    
    // Control Municipal routes - can assign incidents to units and view all incidents
    Route::prefix('control-municipal')->group(function () {
        Route::resource('asignaciones', App\Http\Controllers\AsignacionController::class)->names([
            'index' => 'control-municipal.asignaciones.index',
            'create' => 'control-municipal.asignaciones.create',
            'store' => 'control-municipal.asignaciones.store',
            'show' => 'control-municipal.asignaciones.show',
            'edit' => 'control-municipal.asignaciones.edit',
            'update' => 'control-municipal.asignaciones.update',
            'destroy' => 'control-municipal.asignaciones.destroy',
        ])->parameters(['asignaciones' => 'asignacion']);
        
        // Rutas de Gestión de Usuarios para Control Municipal
        Route::resource('usuarios', App\Http\Controllers\UsuarioController::class)->names([
            'index' => 'control-municipal.usuarios.index',
            'create' => 'control-municipal.usuarios.create',
            'store' => 'control-municipal.usuarios.store',
            'show' => 'control-municipal.usuarios.show',
            'edit' => 'control-municipal.usuarios.edit',
            'update' => 'control-municipal.usuarios.update',
            'destroy' => 'control-municipal.usuarios.destroy',
        ]);
        
        Route::get('/incidencias', [App\Http\Controllers\IncidenciaController::class, 'index'])->name('control-municipal.incidencias.index');
        Route::get('/incidencias/{incidencia}', [App\Http\Controllers\IncidenciaController::class, 'show'])->name('control-municipal.incidencias.show');
        Route::get('/incidencias/{incidencia}/edit', [App\Http\Controllers\IncidenciaController::class, 'edit'])->name('control-municipal.incidencias.edit');
        Route::put('/incidencias/{incidencia}', [App\Http\Controllers\IncidenciaController::class, 'update'])->name('control-municipal.incidencias.update');
        Route::delete('/incidencias/{incidencia}', [App\Http\Controllers\IncidenciaController::class, 'destroy'])->name('control-municipal.incidencias.destroy');
        
        // Rutas en tiempo real (Polling) para incidencias nuevas
        Route::get('/api/check-incidencias', [App\Http\Controllers\Api\IncidenciaRealtimeController::class, 'checkPending'])->name('control-municipal.api.check-incidencias');
        Route::post('/api/incidencias/{id}/notificar', [App\Http\Controllers\Api\IncidenciaRealtimeController::class, 'markAsNotified'])->name('control-municipal.api.notificar-incidencia');
    });
    
    // Serenazgo routes - can view assigned incidents and update status
    Route::prefix('serenazgo')->group(function () {
        Route::resource('evidencias', App\Http\Controllers\EvidenciaController::class)->names([
            'index' => 'serenazgo.evidencias.index',
            'create' => 'serenazgo.evidencias.create',
            'store' => 'serenazgo.evidencias.store',
            'show' => 'serenazgo.evidencias.show',
            'edit' => 'serenazgo.evidencias.edit',
            'update' => 'serenazgo.evidencias.update',
            'destroy' => 'serenazgo.evidencias.destroy',
        ]);
        Route::get('/incidencias', [App\Http\Controllers\IncidenciaController::class, 'index'])->name('serenazgo.incidencias.index');
        Route::get('/incidencias/{incidencia}', [App\Http\Controllers\IncidenciaController::class, 'show'])->name('serenazgo.incidencias.show');
        Route::get('/incidencias/{incidencia}/datos', [App\Http\Controllers\IncidenciaController::class, 'getDatosIncidencia'])->name('serenazgo.incidencias.datos');
        Route::put('/incidencias/{incidencia}/actualizar-estado', [App\Http\Controllers\IncidenciaController::class, 'actualizarEstado'])->name('incidencias.actualizar_estado');
        
        // Rutas para iniciar y finalizar atención (Operaciones de Campo)
        Route::patch('/incidencias/{incidencia}/iniciar', [App\Http\Controllers\IncidenciaController::class, 'iniciarAtencion'])->name('serenazgo.incidencias.iniciar');
        Route::patch('/incidencias/{incidencia}/finalizar', [App\Http\Controllers\IncidenciaController::class, 'finalizarIntervencion'])->name('serenazgo.incidencias.finalizar');
        
        // Rutas en tiempo real (Polling) para asignaciones
        Route::get('/api/check-asignaciones', [App\Http\Controllers\Api\AsignacionRealtimeController::class, 'checkPending'])->name('serenazgo.api.check-asignaciones');
        Route::post('/api/asignaciones/{id}/recibir', [App\Http\Controllers\Api\AsignacionRealtimeController::class, 'markAsReceived'])->name('serenazgo.api.recibir-asignacion');
    });
});