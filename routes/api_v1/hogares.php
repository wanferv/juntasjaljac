<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\HogarController;

/*
|--------------------------------------------------------------------------
| Rutas API para Gestión de Hogares
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum'])->group(function () {
    
    // Obtener listado de todos los hogares con paginación
    Route::get('/hogares', [HogarController::class, 'index'])
        ->name('api.v1.hogares.index');
    
    // Obtener hogares de un ciudadano específico
    Route::get('/hogares/ciudadano/{ciudadanoId}', [HogarController::class, 'getHogaresPorCiudadano'])
        ->name('api.v1.hogares.ciudadano');
    
    // Crear nuevo hogar
    Route::post('/hogares', [HogarController::class, 'store'])
        ->name('api.v1.hogares.store');
    
    // Obtener hogar específico
    Route::get('/hogares/{hogarId}', [HogarController::class, 'show'])
        ->name('api.v1.hogares.show');
    
    // Actualizar hogar
    Route::put('/hogares/{hogarId}', [HogarController::class, 'update'])
        ->name('api.v1.hogares.update');
    
    // Alternar estado del hogar
    Route::patch('/hogares/{hogarId}/toggle-estado', [HogarController::class, 'toggleEstado'])
        ->name('api.v1.hogares.toggle-estado');
    
    // Agregar miembro a hogar existente
    Route::post('/hogares/{hogarId}/miembros', [HogarController::class, 'agregarMiembro'])
        ->name('api.v1.hogares.agregar-miembro');
    
    // Remover miembro de hogar
    Route::delete('/hogares/{hogarId}/miembros/{ciudadanoId}', [HogarController::class, 'removerMiembro'])
        ->name('api.v1.hogares.remover-miembro');
    
    // Obtener miembros de un hogar
    Route::get('/hogares/{hogarId}/miembros', [HogarController::class, 'getMiembros'])
        ->name('api.v1.hogares.miembros');
    
    // Buscar ciudadanos para agregar a hogar
    Route::get('/hogares/buscar-ciudadanos', [HogarController::class, 'buscarCiudadanos'])
        ->name('api.v1.hogares.buscar-ciudadanos');
    
    // Eliminar hogar completo
    Route::delete('/hogares/{hogarId}', [HogarController::class, 'destroy'])
        ->name('api.v1.hogares.destroy');
});