<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use App\Models\AnalyticsSnapshot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\Artisan;

class AnalyticsController extends Controller
{
    protected $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    /**
     * Generar snapshot manual de indicadores.
     */
    public function generateSnapshot()
    {
        try {
            Artisan::call('analytics:snapshot');
            return response()->json(['status' => 'success', 'message' => 'Snapshot generado correctamente.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Generar predicciones de ICV para ciudadanos.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function predict(Request $request)
    {
        $ciudadanoIds = [];

        // Si se envían IDs específicos, validarlos
        if ($request->has('ciudadano_ids')) {
            $validator = Validator::make($request->all(), [
                'ciudadano_ids' => 'required|array',
                'ciudadano_ids.*' => 'integer|exists:gup_ciudadanos,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors()
                ], 422);
            }
            $ciudadanoIds = $request->input('ciudadano_ids');
        } else {
            // Si no se envían IDs, tomar una muestra aleatoria de ciudadanos con historia
            $ciudadanoIds = AnalyticsSnapshot::select('id_ciudadano')
                ->distinct()
                ->inRandomOrder()
                ->limit(5)
                ->pluck('id_ciudadano')
                ->toArray();

            if (empty($ciudadanoIds)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No se encontraron ciudadanos con historial para realizar predicciones.'
                ], 404);
            }
        }

        try {
            $result = $this->analyticsService->predictForCitizens($ciudadanoIds);
            return response()->json($result);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Excepción en AnalyticsController: " . $e->getMessage());
            \Illuminate\Support\Facades\Log::error($e->getTraceAsString());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Error interno al procesar predicciones: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener estadísticas críticas globales.
     */
    public function getCriticalStats()
    {
        try {
            $stats = $this->analyticsService->getCriticalStats();
            return response()->json(['status' => 'success', 'data' => $stats]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Error en getCriticalStats: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Obtener detalles completos de un ciudadano.
     */
    public function getCitizenDetails($id)
    {
        try {
            $details = $this->analyticsService->getCitizenDetails($id);
            return response()->json(['status' => 'success', 'data' => $details]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Error en getCitizenDetails: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
