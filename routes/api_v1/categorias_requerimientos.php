<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaRequerimientoController;

/*
|--------------------------------------------------------------------------
| API Routes - Categorías de Requerimientos
|--------------------------------------------------------------------------
|
| Rutas para gestionar el catálogo de categorías de requerimientos.
| Endpoint público para obtener la lista de categorías disponibles.
|
*/

// Rutas públicas (sin autenticación)
Route::prefix('categorias-requerimientos')->group(function () {
    // Listar todas las categorías
    Route::get('/', [CategoriaRequerimientoController::class, 'index']);
});
