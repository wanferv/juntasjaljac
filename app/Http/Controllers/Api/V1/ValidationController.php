<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Ciudadano;
use App\Services\Validation\RenecValidationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Controlador para validación de identidad con RENEC
 */
class ValidationController extends Controller
{
    protected RenecValidationService $validationService;

    public function __construct(RenecValidationService $validationService)
    {
        $this->validationService = $validationService;
    }

    /**
     * Valida la identidad de un ciudadano específico
     *
     * @param int $id ID del ciudadano
     * @return JsonResponse
     */
    public function validateCiudadano(int $id): JsonResponse
    {
        $ciudadano = Ciudadano::find($id);

        if (!$ciudadano) {
            return response()->json([
                'success' => false,
                'message' => 'Ciudadano no encontrado',
                'data' => null
            ], 404);
        }

        $resultado = $this->validationService->validateCiudadano($ciudadano);

        return response()->json($resultado);
    }

    /**
     * Obtiene el estado de validación de un ciudadano
     *
     * @param int $id ID del ciudadano
     * @return JsonResponse
     */
    public function getValidationStatus(int $id): JsonResponse
    {
        $ciudadano = Ciudadano::find($id);

        if (!$ciudadano) {
            return response()->json([
                'success' => false,
                'message' => 'Ciudadano no encontrado',
                'data' => null
            ], 404);
        }

        $status = $this->validationService->getValidationStatus($ciudadano);

        return response()->json([
            'success' => true,
            'message' => 'Estado de validación obtenido',
            'data' => $status
        ]);
    }

    /**
     * Valida múltiples ciudadanos en lote
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function validateBatch(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'ciudadano_ids' => 'required|array',
            'ciudadano_ids.*' => 'required|integer|exists:gup_ciudadanos,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos de validación incorrectos',
                'errors' => $validator->errors()
            ], 422);
        }

        $resultados = $this->validationService->validateBatch($request->ciudadano_ids);

        return response()->json([
            'success' => true,
            'message' => 'Validación en lote completada',
            'data' => $resultados
        ]);
    }

    /**
     * Obtiene información del proveedor de validación actual
     *
     * @return JsonResponse
     */
    public function getProviderInfo(): JsonResponse
    {
        $provider = $this->validationService->getProvider();

        return response()->json([
            'success' => true,
            'message' => 'Información del proveedor obtenida',
            'data' => [
                'provider_name' => $provider->getProviderName(),
                'is_available' => $provider->isAvailable(),
                'mode' => config('services.renec.mode', 'mock')
            ]
        ]);
    }

    /**
     * Obtiene estadísticas de validación
     *
     * @return JsonResponse
     */
    public function getValidationStats(): JsonResponse
    {
        $stats = [
            'total_ciudadanos' => Ciudadano::count(),
            'validados' => Ciudadano::where('validacion_renec_estado', 'validado')->count(),
            'rechazados' => Ciudadano::where('validacion_renec_estado', 'rechazado')->count(),
            'pendientes' => Ciudadano::where('validacion_renec_estado', 'pendiente')->count(),
            'con_error' => Ciudadano::where('validacion_renec_estado', 'error')->count(),
            'porcentaje_validado' => 0
        ];

        if ($stats['total_ciudadanos'] > 0) {
            $stats['porcentaje_validado'] = round(($stats['validados'] / $stats['total_ciudadanos']) * 100, 2);
        }

        return response()->json([
            'success' => true,
            'message' => 'Estadísticas de validación obtenidas',
            'data' => $stats
        ]);
    }
}
