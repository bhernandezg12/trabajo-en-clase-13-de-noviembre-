<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonaController;

// Aplicar rate limiting (throttle:api = 10 peticiones/minuto)
Route::middleware('throttle:api')->group(function () {
    Route::get('/personas', [PersonaController::class, 'index']);
    Route::get('/personas/{id}', [PersonaController::class, 'show']);
});
