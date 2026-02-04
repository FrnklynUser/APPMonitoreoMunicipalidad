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
    
    // Incident management routes
    Route::resource('incidencias', App\Http\Controllers\IncidenciaController::class);
    Route::resource('asignaciones', App\Http\Controllers\AsignacionController::class);
    Route::resource('evidencias', App\Http\Controllers\EvidenciaController::class);
});
