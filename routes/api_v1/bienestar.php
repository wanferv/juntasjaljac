<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\BienestarController;

Route::prefix('bienestar')->group(function () {
    Route::get('/listar', [BienestarController::class, 'listar']);
    Route::get('/detalle/{id}', [BienestarController::class, 'detalle']);
});
