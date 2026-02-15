<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'service' => 'Serenazgo API']);
});

// RENIEC DNI Validation API
Route::get('/reniec/{dni}', [App\Http\Controllers\Api\ReniecController::class, 'consultarDni'])
    ->where('dni', '\d{8}')
    ->middleware('throttle:10,1');
