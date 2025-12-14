<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\BienestarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BienestarController extends Controller
{
    protected $bienestarService;

    public function __construct(BienestarService $bienestarService)
    {
        $this->bienestarService = $bienestarService;
    }

    /**
     * API para obtener datos paginados (Ajax)
     */
    public function listar(Request $request)
    {
        $filtros = $request->only(['busqueda']);
        
        $user = Auth::user();
        $activeJuntaId = session('active_junta_id');

        // Lógica de permisos para filtro de Junta
        if ($user && $user->can('viewall')) {
            // Si tiene permiso 'viewall', puede filtrar por cualquier junta si lo solicita
            if ($request->has('junta_id') && $request->junta_id) {
                $filtros['junta_id'] = $request->junta_id;
            }
            // También puede filtrar por tipo de junta (Todas JAC o Todas JAL)
            if ($request->has('tipo_junta_id') && $request->tipo_junta_id) {
                $filtros['tipo_junta_id'] = $request->tipo_junta_id;
            }
            // Si no envía nada, ve todo
        } else {
            // Si no tiene permiso 'viewall', se fuerza la junta activa
            if ($activeJuntaId) {
                $filtros['junta_id'] = $activeJuntaId;
            } else {
                // Si no hay junta activa y no tiene permisos globales, se bloquea el acceso
                return response()->json([
                    'success' => false,
                    'message' => 'Debe seleccionar una Junta de Acción Comunal para ver los indicadores.',
                    'error_code' => 'NO_ACTIVE_JUNTA'
                ], 403);
            }
        }

        $data = $this->bienestarService->listarIndicadores($filtros);
        
        // Transformar datos para incluir el nivel de riesgo calculado
        $data->getCollection()->transform(function ($item) {
            $riesgo = $this->bienestarService->calcularNivelRiesgo($item->indicador_privacion);
            $item->riesgo_nivel = $riesgo['nivel'];
            $item->riesgo_color = $riesgo['color'];
            $item->riesgo_label = $riesgo['label'];
            return $item;
        });

        return response()->json($data);
    }

    /**
     * API para obtener detalle de un ciudadano
     */
    public function detalle($id)
    {
        try {
            $data = $this->bienestarService->obtenerDetalleCiudadano($id);
            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Ciudadano no encontrado'], 404);
        }
    }
}
