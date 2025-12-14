<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ElegibilidadService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ElegibilidadController extends Controller
{
    protected $elegibilidadService;

    public function __construct(ElegibilidadService $elegibilidadService)
    {
        $this->elegibilidadService = $elegibilidadService;
        $this->middleware('auth:sanctum');
    }

    /**
     * Valida automáticamente todos los requerimientos de una postulación
     * 
     * POST /api/v1/postulaciones/{id}/validar-requerimientos
     */
    public function validarRequerimientos(int $id): JsonResponse
    {
        try {
            $resultado = $this->elegibilidadService->validarRequerimientosAutomaticos($id);
            
            return response()->json($resultado, $resultado['success'] ? 200 : 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al validar requerimientos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtiene el estado actual de cumplimiento de requerimientos
     * 
     * GET /api/v1/postulaciones/{id}/estado-requerimientos
     */
    public function estadoRequerimientos(int $id): JsonResponse
    {
        try {
            $estado = $this->elegibilidadService->obtenerEstadoRequerimientos($id);
            
            return response()->json([
                'success' => true,
                'data' => $estado
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al consultar estado: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verificación manual de un requerimiento específico
     * 
     * PUT /api/v1/postulacion-requerimientos/{id}/verificar
     */
    public function verificarManual(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'cumple' => 'required|boolean',
            'observaciones' => 'nullable|string|max:1000',
            'motivo_rechazo' => 'required_if:cumple,false|nullable|string|max:500'
        ]);

        try {
            $postulacionReq = \App\Models\PostulacionRequerimiento::findOrFail($id);
            
            /** @var \App\Models\User $user */
            $user = $request->user();
            
            $postulacionReq->update([
                'cumple' => $request->cumple ? 1 : 0,
                'observaciones' => $request->observaciones,
                'motivo_rechazo' => $request->cumple ? null : $request->motivo_rechazo,
                'verificado_por' => $user->id,
                'fecha_verificacion' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Requerimiento verificado exitosamente',
                'data' => $postulacionReq->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al verificar requerimiento: ' . $e->getMessage()
            ], 500);
        }
    }
}
