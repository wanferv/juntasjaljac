<?php

namespace App\Http\Controllers;

use App\Models\ProyectoComunitario;
use App\Services\EvaluacionIaService;
use Illuminate\Http\Request;

class EvaluacionIaController extends Controller
{
    protected $evaluacionService;

    public function __construct(EvaluacionIaService $evaluacionService)
    {
        $this->evaluacionService = $evaluacionService;
    }

    public function evaluar($id)
    {
        $proyecto = ProyectoComunitario::findOrFail($id);

        try {
            $evaluacion = $this->evaluacionService->evaluarProyecto($proyecto);
            
            return response()->json([
                'success' => true,
                'message' => 'Evaluación completada con éxito.',
                'data' => $evaluacion
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al evaluar el proyecto: ' . $e->getMessage()
            ], 500);
        }
    }
}
