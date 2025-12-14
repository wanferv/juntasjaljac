<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PoblacionObjetivoController;

/*
|--------------------------------------------------------------------------
| Rutas API de Población Objetivo
|--------------------------------------------------------------------------
|
| Rutas para gestionar el catálogo de población objetivo.
| Rutas públicas: index, todas, show
| Rutas protegidas: store, update, destroy, exportar (requieren auth:sanctum)
|
*/

// Rutas públicas
Route::get('/poblacion-objetivo', [PoblacionObjetivoController::class, 'index']);
Route::get('/poblacion-objetivo/todas', [PoblacionObjetivoController::class, 'todas']);
Route::get('/poblacion-objetivo/{id}', [PoblacionObjetivoController::class, 'show']);

// Rutas protegidas con Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/poblacion-objetivo', [PoblacionObjetivoController::class, 'store']);
    Route::put('/poblacion-objetivo/{id}', [PoblacionObjetivoController::class, 'update']);
    Route::delete('/poblacion-objetivo/{id}', [PoblacionObjetivoController::class, 'destroy']);
    Route::get('/poblacion-objetivo/exportar/datos', [PoblacionObjetivoController::class, 'exportar']);
});
