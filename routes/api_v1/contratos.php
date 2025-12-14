<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ContratoController;

Route::prefix('contratos')->middleware(['web', 'auth'])->group(function () {
    Route::get('/', [ContratoController::class, 'index']);
    Route::get('/{id}', [ContratoController::class, 'show']);
    Route::post('/{id}/activar', [ContratoController::class, 'activar']);
    Route::post('/{id}/desactivar', [ContratoController::class, 'desactivar']);
});
