<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\PoblacionObjetivoService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReporteExport;

class PoblacionObjetivoController extends Controller
{
    protected $poblacionObjetivoService;

    public function __construct(PoblacionObjetivoService $poblacionObjetivoService)
    {
        $this->poblacionObjetivoService = $poblacionObjetivoService;
    }

    /**
     * Listar poblaciones objetivo con paginación y filtros
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filtros = [
                'nombre' => $request->input('nombre'),
                'descripcion' => $request->input('descripcion'),
                'ordenar_por' => $request->input('ordenar_por', 'name'),
                'orden_direccion' => $request->input('orden_direccion', 'asc'),
                'por_pagina' => $request->input('por_pagina', 15),
            ];

            $poblaciones = $this->poblacionObjetivoService->listar($filtros);

            return response()->json([
                'success' => true,
                'data' => $poblaciones->items(),
                'pagination' => [
                    'total' => $poblaciones->total(),
                    'per_page' => $poblaciones->perPage(),
                    'current_page' => $poblaciones->currentPage(),
                    'last_page' => $poblaciones->lastPage(),
                    'from' => $poblaciones->firstItem(),
                    'to' => $poblaciones->lastItem(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener poblaciones objetivo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener todas las poblaciones objetivo sin paginación
     *
     * @return JsonResponse
     */
    public function todas(): JsonResponse
    {
        try {
            $poblaciones = $this->poblacionObjetivoService->obtenerTodas();

            return response()->json([
                'success' => true,
                'data' => $poblaciones
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener poblaciones objetivo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar una población objetivo específica
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $poblacion = $this->poblacionObjetivoService->buscar($id);

            if (!$poblacion) {
                return response()->json([
                    'success' => false,
                    'message' => 'Población objetivo no encontrada.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $poblacion
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener población objetivo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear nueva población objetivo
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:100|unique:gup_o_poblacion_objetivo,name',
                'descripcion' => 'nullable|string|max:255',
            ], [
                'name.required' => 'El nombre es obligatorio.',
                'name.unique' => 'Ya existe una población objetivo con este nombre.',
                'name.max' => 'El nombre no puede exceder 100 caracteres.',
                'descripcion.max' => 'La descripción no puede exceder 255 caracteres.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación.',
                    'errors' => $validator->errors()
                ], 422);
            }

            $poblacion = $this->poblacionObjetivoService->crear($request->only(['name', 'descripcion']));

            return response()->json([
                'success' => true,
                'message' => 'Población objetivo creada exitosamente.',
                'data' => $poblacion
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear población objetivo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar población objetivo existente
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:100|unique:gup_o_poblacion_objetivo,name,' . $id,
                'descripcion' => 'nullable|string|max:255',
            ], [
                'name.required' => 'El nombre es obligatorio.',
                'name.unique' => 'Ya existe una población objetivo con este nombre.',
                'name.max' => 'El nombre no puede exceder 100 caracteres.',
                'descripcion.max' => 'La descripción no puede exceder 255 caracteres.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación.',
                    'errors' => $validator->errors()
                ], 422);
            }

            $poblacion = $this->poblacionObjetivoService->actualizar($id, $request->only(['name', 'descripcion']));

            return response()->json([
                'success' => true,
                'message' => 'Población objetivo actualizada exitosamente.',
                'data' => $poblacion
            ]);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Población objetivo no encontrada.' ? 404 : 500;
            
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar población objetivo: ' . $e->getMessage()
            ], $statusCode);
        }
    }

    /**
     * Eliminar población objetivo
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->poblacionObjetivoService->eliminar($id);

            return response()->json([
                'success' => true,
                'message' => 'Población objetivo eliminada exitosamente.'
            ]);
        } catch (\Exception $e) {
            $statusCode = $e->getMessage() === 'Población objetivo no encontrada.' ? 404 : 500;
            
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar población objetivo: ' . $e->getMessage()
            ], $statusCode);
        }
    }

    /**
     * Exportar poblaciones objetivo
     *
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|JsonResponse
     */
    public function exportar(Request $request)
    {
        try {
            $formato = $request->input('formato', 'xlsx');
            
            // Validar formato
            if (!in_array($formato, ['xlsx', 'csv', 'pdf'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Formato no válido. Use: xlsx, csv o pdf.'
                ], 400);
            }

            // Obtener datos con filtros si existen
            $filtros = [
                'nombre' => $request->input('nombre'),
                'descripcion' => $request->input('descripcion'),
                'ordenar_por' => $request->input('ordenar_por', 'name'),
                'orden_direccion' => $request->input('orden_direccion', 'asc'),
            ];

            $query = \App\Models\PoblacionObjetivo::query();

            if (!empty($filtros['nombre'])) {
                $query->where('name', 'like', '%' . $filtros['nombre'] . '%');
            }

            if (!empty($filtros['descripcion'])) {
                $query->where('descripcion', 'like', '%' . $filtros['descripcion'] . '%');
            }

            $query->orderBy($filtros['ordenar_por'], $filtros['orden_direccion']);

            $poblaciones = $query->get()->map(function($poblacion) {
                return [
                    'ID' => $poblacion->id,
                    'Nombre' => $poblacion->name,
                    'Descripción' => $poblacion->descripcion ?? 'N/A',
                ];
            });

            $nombreArchivo = 'poblacion_objetivo_' . date('Y-m-d_His');

            return Excel::download(
                new ReporteExport($poblaciones, 'Población Objetivo'), 
                $nombreArchivo . '.' . $formato, 
                $formato === 'csv' ? \Maatwebsite\Excel\Excel::CSV : ($formato === 'pdf' ? \Maatwebsite\Excel\Excel::DOMPDF : \Maatwebsite\Excel\Excel::XLSX)
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar datos: ' . $e->getMessage()
            ], 500);
        }
    }
}
