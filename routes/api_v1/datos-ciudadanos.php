<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DatosCiudadanoController;

/**
 * Rutas API v1 para Datos de Ciudadanos
 * Prefijo: /api/v1/datos-ciudadanos
 */

// Catálogos públicos
Route::get('/catalogos', [DatosCiudadanoController::class, 'catalogos'])->name('datos-ciudadanos.catalogos');
Route::get('/opciones/{idTipoDato}', [DatosCiudadanoController::class, 'opciones'])->name('datos-ciudadanos.opciones');
Route::get('/tipos-por-categoria/{idCategoria}', [DatosCiudadanoController::class, 'tiposPorCategoria'])->name('datos-ciudadanos.tipos-categoria');

// Rutas protegidas con Sanctum
Route::middleware('auth:sanctum')->group(function () {
    // Verificar si un ciudadano tiene datos
    Route::get('/{idCiudadano}/verificar', [DatosCiudadanoController::class, 'verificar'])->name('datos-ciudadanos.verificar');
    
    // CRUD básico
    Route::get('/{idCiudadano}', [DatosCiudadanoController::class, 'index'])->name('datos-ciudadanos.index');
    Route::post('/', [DatosCiudadanoController::class, 'store'])->name('datos-ciudadanos.store');
    Route::put('/{id}', [DatosCiudadanoController::class, 'update'])->name('datos-ciudadanos.update');
    Route::delete('/{id}', [DatosCiudadanoController::class, 'destroy'])->name('datos-ciudadanos.destroy');
    
    // Registro masivo
    Route::post('/masivo', [DatosCiudadanoController::class, 'storeMasivo'])->name('datos-ciudadanos.masivo');
});
