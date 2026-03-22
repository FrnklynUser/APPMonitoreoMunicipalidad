<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\Api\ReniecController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'service' => 'Serenazgo API']);
});

// RENIEC DNI Validation API
Route::get('/reniec/{dni}', [ReniecController::class, 'consultarDni'])
    ->where('dni', '\d{8}')
    ->middleware('throttle:10,1');

// User Existence check
Route::get('/usuarios/verificar', function (Request $request) {
    $dni = $request->query('dni');
    $email = $request->query('email');
    
    $query = User::query();
    
    if ($dni) $query->where('dni', $dni);
    if ($email) $query->where('email', $email);
    
    return response()->json([
        'exists' => $query->exists()
    ]);
})->middleware('throttle:30,1');
