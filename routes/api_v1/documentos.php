<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\DocumentoController;

Route::prefix('documentos')->middleware(['web', 'auth'])->group(function () {
    Route::get('/', [DocumentoController::class, 'index']);
    Route::post('/', [DocumentoController::class, 'store']);
    Route::get('/{id}/detalle', [DocumentoController::class, 'show']);
    Route::post('/{id}/firmar', [DocumentoController::class, 'firmar']);
    Route::post('/{id}/status', [DocumentoController::class, 'updateStatus']);
    Route::post('/{id}/version', [DocumentoController::class, 'newVersion']);
});
