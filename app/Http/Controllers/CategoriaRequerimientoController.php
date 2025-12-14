<?php

namespace App\Http\Controllers;

use App\Models\CategoriaRequerimiento;
use Illuminate\Http\JsonResponse;

class CategoriaRequerimientoController extends Controller
{
    /**
     * Listar todas las categorías de requerimientos
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $categorias = CategoriaRequerimiento::ordenado()->get();

            return response()->json([
                'success' => true,
                'data' => $categorias->map(function ($categoria) {
                    return [
                        'id' => $categoria->id,
                        'value' => $categoria->name,
                        'label' => $categoria->nombre_formateado
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar las categorías: ' . $e->getMessage()
            ], 500);
        }
    }
}
