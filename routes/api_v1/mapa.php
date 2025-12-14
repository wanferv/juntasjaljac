<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\MapaController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/mapa/datos', [MapaController::class, 'index']);
});
