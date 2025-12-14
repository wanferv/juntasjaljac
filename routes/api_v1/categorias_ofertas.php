<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriasOfertaController;

/*
|--------------------------------------------------------------------------
| API Routes - Categorías de Ofertas
|--------------------------------------------------------------------------
*/

Route::prefix('categorias-ofertas')->group(function () {
    
    // Rutas públicas (sin autenticación)
    Route::get('/todas', [CategoriasOfertaController::class, 'todas']);
    Route::get('/', [CategoriasOfertaController::class, 'index']);
    Route::get('/{id}', [CategoriasOfertaController::class, 'show']);
    
    // Rutas protegidas (requieren autenticación)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [CategoriasOfertaController::class, 'store']);
        Route::put('/{id}', [CategoriasOfertaController::class, 'update']);
        Route::delete('/{id}', [CategoriasOfertaController::class, 'destroy']);
    });
});
