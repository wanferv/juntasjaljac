<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\VotacionController;

// Public API routes for public voting
Route::prefix('votaciones')->group(function () {
    Route::get('/activas-publicas', [VotacionController::class, 'publicActiveVotaciones']);
    Route::post('/{id}/votar-publico', [VotacionController::class, 'votar']);
    Route::get('/{id}/boletines-publicos', [VotacionController::class, 'publicBoletines']);
});

Route::prefix('votaciones')->middleware(['web', 'auth'])->group(function () {
    Route::get('/', [VotacionController::class, 'index']);
    Route::post('/', [VotacionController::class, 'store']);
    Route::get('/{id}', [VotacionController::class, 'show'])->where('id', '[0-9]+');
    Route::put('/{id}', [VotacionController::class, 'update'])->where('id', '[0-9]+');
    Route::delete('/{id}', [VotacionController::class, 'destroy'])->where('id', '[0-9]+');
    Route::post('/{id}/votar', [VotacionController::class, 'votar'])->where('id', '[0-9]+');
    Route::get('/{id}/resultados', [VotacionController::class, 'resultados'])->where('id', '[0-9]+');
    Route::get('/{id}/boletin', [VotacionController::class, 'generarBoletin'])->where('id', '[0-9]+');
    Route::patch('/{id}/estado', [VotacionController::class, 'cambiarEstado'])->where('id', '[0-9]+');
});
