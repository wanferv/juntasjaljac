<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ContratoService;
use Illuminate\Http\Request;

class ContratoController extends Controller
{
    protected $contratoService;

    public function __construct(ContratoService $contratoService)
    {
        $this->contratoService = $contratoService;
    }

    public function index(Request $request)
    {
        try {
            $filters = $request->only(['activo', 'tipo_contrato_id']);
            $contratos = $this->contratoService->obtenerContratos($filters);
            return response()->json(['success' => true, 'data' => $contratos]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error obteniendo contratos: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al cargar contratos'], 500);
        }
    }

    public function show($id)
    {
        try {
            $contrato = \App\Models\ContratoDocumento::with(['tipoContrato', 'creador', 'ejecuciones'])
                ->findOrFail($id);
            
            return response()->json(['success' => true, 'data' => $contrato]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Contrato no encontrado'], 404);
        }
    }

    public function activar($id)
    {
        try {
            $this->contratoService->activarContrato($id);
            return response()->json(['success' => true, 'message' => 'Contrato activado correctamente']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error activando contrato: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al activar contrato'], 500);
        }
    }

    public function desactivar($id)
    {
        try {
            $this->contratoService->desactivarContrato($id);
            return response()->json(['success' => true, 'message' => 'Contrato desactivado correctamente']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error desactivando contrato: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al desactivar contrato'], 500);
        }
    }
}
