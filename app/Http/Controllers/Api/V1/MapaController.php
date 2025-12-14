<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\MapaService;
use Illuminate\Http\JsonResponse;
use Exception;

class MapaController extends Controller
{
    protected $mapaService;

    public function __construct(MapaService $mapaService)
    {
        $this->mapaService = $mapaService;
    }

    /**
     * Obtener datos para el mapa (Capas JAC, JAL y Comunas)
     */
    public function index(): JsonResponse
    {
        try {
            $juntas = $this->mapaService->obtenerJuntasGeo();
            $comunas = $this->mapaService->obtenerComunasGeo();

            return response()->json([
                'success' => true,
                'data' => [
                    'jac' => $juntas['jac'],
                    'jal' => $juntas['jal'],
                    'comunas' => $comunas
                ],
                'message' => 'Datos del mapa obtenidos exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener datos del mapa',
                'error' => config('app.debug') ? $e->getMessage() : 'Ocurrió un error inesperado.'
            ], 500);
        }
    }
}
