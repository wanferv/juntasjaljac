<?php

use App\Http\Controllers\Api\V1\EntidadOfertanteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas API para Entidades Ofertantes v1.0
|--------------------------------------------------------------------------
|
| Estas rutas manejan la gestión de entidades ofertantes y sus tipos.
|
*/

// Catálogo de tipos de entidades (público)
Route::get('/tipos-entidades-ofertantes', [EntidadOfertanteController::class, 'getTiposEntidades'])
    ->name('tipos-entidades-ofertantes.index');

// CRUD de Entidades Ofertantes
Route::prefix('entidades-ofertantes')->group(function () {
    
    // Rutas públicas
    Route::get('/', [EntidadOfertanteController::class, 'index'])
        ->name('entidades-ofertantes.index');
    
    Route::get('/select', [EntidadOfertanteController::class, 'getParaSelect'])
        ->name('entidades-ofertantes.select');
    
    Route::get('/{id}', [EntidadOfertanteController::class, 'show'])
        ->name('entidades-ofertantes.show');
    
    // Rutas protegidas (requieren autenticación)
    Route::middleware(['auth:sanctum'])->group(function () {
        
        Route::post('/', [EntidadOfertanteController::class, 'store'])
            ->name('entidades-ofertantes.store');
        
        Route::put('/{id}', [EntidadOfertanteController::class, 'update'])
            ->name('entidades-ofertantes.update');
        
        Route::delete('/{id}', [EntidadOfertanteController::class, 'destroy'])
            ->name('entidades-ofertantes.destroy');
    });
});
