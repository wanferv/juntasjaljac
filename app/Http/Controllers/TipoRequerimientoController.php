<?php

namespace App\Http\Controllers;

use App\Services\TipoRequerimientoService;
use App\Exports\TiposRequerimientosExport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;

class TipoRequerimientoController extends Controller
{
    protected $tipoRequerimientoService;

    public function __construct(TipoRequerimientoService $tipoRequerimientoService)
    {
        $this->tipoRequerimientoService = $tipoRequerimientoService;
    }

    /**
     * Listar tipos de requerimientos con paginación y filtros
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filtros = [
                'search' => $request->input('search'),
                'categoria' => $request->input('categoria'),
                'activo' => $request->input('activo', true),
                'permite_archivo' => $request->input('permite_archivo'),
                'order_by' => $request->input('order_by', 'categoria_id'),
                'order_dir' => $request->input('order_dir', 'asc')
            ];

            $perPage = $request->input('per_page', 15);

            $tipos = $this->tipoRequerimientoService->listar($filtros, $perPage);

            return response()->json([
                'success' => true,
                'data' => $tipos->items(),
                'pagination' => [
                    'total' => $tipos->total(),
                    'per_page' => $tipos->perPage(),
                    'current_page' => $tipos->currentPage(),
                    'last_page' => $tipos->lastPage(),
                    'from' => $tipos->firstItem(),
                    'to' => $tipos->lastItem()
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los tipos de requerimientos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener todos los tipos de requerimientos sin paginación
     *
     * @return JsonResponse
     */
    public function todas(): JsonResponse
    {
        try {
            $tipos = $this->tipoRequerimientoService->obtenerTodos();

            return response()->json([
                'success' => true,
                'data' => $tipos
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los tipos de requerimientos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener un tipo de requerimiento por ID
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $tipo = $this->tipoRequerimientoService->obtenerPorId($id);

            if (!$tipo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tipo de requerimiento no encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $tipo
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el tipo de requerimiento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear un nuevo tipo de requerimiento
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'categoria_id' => 'required|integer|exists:gup_o_categorias_requerimientos,id',
            'name' => 'required|string|max:150|unique:gup_o_tipos_requerimientos,name',
            'descripcion' => 'nullable|string|max:255',
            'obligatorio_default' => 'boolean',
            'permite_archivo' => 'boolean',
            'formato_aceptado' => 'nullable|string|max:100',
            'activo' => 'boolean',
            // Validaciones para campos de validación automática
            'es_automatizable' => 'boolean',
            'campo_validar' => 'nullable|required_if:es_automatizable,true|string|in:edad,genero,ciudad,estrato,discapacidad,nivel_educativo',
            'operador_validacion' => 'nullable|required_if:es_automatizable,true|string|in:BETWEEN,IN,=,>=,<=,>,<',
            'valor_esperado' => 'nullable|string',
            'valor_minimo' => 'nullable|string|max:50',
            'valor_maximo' => 'nullable|string|max:50'
        ], [
            'categoria_id.required' => 'La categoría es obligatoria',
            'categoria_id.integer' => 'La categoría debe ser un número válido',
            'categoria_id.exists' => 'La categoría seleccionada no existe',
            'name.required' => 'El nombre es obligatorio',
            'name.max' => 'El nombre no puede exceder 150 caracteres',
            'name.unique' => 'Ya existe un tipo de requerimiento con ese nombre',
            'descripcion.max' => 'La descripción no puede exceder 255 caracteres',
            'formato_aceptado.max' => 'El formato aceptado no puede exceder 100 caracteres',
            'campo_validar.required_if' => 'El campo a validar es obligatorio cuando está habilitada la validación automática',
            'campo_validar.in' => 'El campo a validar debe ser uno de: edad, genero, ciudad, estrato, discapacidad, nivel_educativo',
            'operador_validacion.required_if' => 'El operador de validación es obligatorio cuando está habilitada la validación automática',
            'operador_validacion.in' => 'El operador debe ser uno de: BETWEEN, IN, =, >=, <=, >, <'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $tipo = $this->tipoRequerimientoService->crear($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Tipo de requerimiento creado exitosamente',
                'data' => $tipo->load('categoria')
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el tipo de requerimiento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar un tipo de requerimiento
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'categoria_id' => 'required|integer|exists:gup_o_categorias_requerimientos,id',
            'name' => 'required|string|max:150|unique:gup_o_tipos_requerimientos,name,' . $id,
            'descripcion' => 'nullable|string|max:255',
            'obligatorio_default' => 'boolean',
            'permite_archivo' => 'boolean',
            'formato_aceptado' => 'nullable|string|max:100',
            'activo' => 'boolean',
            // Validaciones para campos de validación automática
            'es_automatizable' => 'boolean',
            'campo_validar' => 'nullable|required_if:es_automatizable,true|string|in:edad,genero,ciudad,estrato,discapacidad,nivel_educativo',
            'operador_validacion' => 'nullable|required_if:es_automatizable,true|string|in:BETWEEN,IN,=,>=,<=,>,<',
            'valor_esperado' => 'nullable|string',
            'valor_minimo' => 'nullable|string|max:50',
            'valor_maximo' => 'nullable|string|max:50'
        ], [
            'categoria_id.required' => 'La categoría es obligatoria',
            'categoria_id.integer' => 'La categoría debe ser un número válido',
            'categoria_id.exists' => 'La categoría seleccionada no existe',
            'name.required' => 'El nombre es obligatorio',
            'name.max' => 'El nombre no puede exceder 150 caracteres',
            'name.unique' => 'Ya existe otro tipo de requerimiento con ese nombre',
            'descripcion.max' => 'La descripción no puede exceder 255 caracteres',
            'formato_aceptado.max' => 'El formato aceptado no puede exceder 100 caracteres',
            'campo_validar.required_if' => 'El campo a validar es obligatorio cuando está habilitada la validación automática',
            'campo_validar.in' => 'El campo a validar debe ser uno de: edad, genero, ciudad, estrato, discapacidad, nivel_educativo',
            'operador_validacion.required_if' => 'El operador de validación es obligatorio cuando está habilitada la validación automática',
            'operador_validacion.in' => 'El operador debe ser uno de: BETWEEN, IN, =, >=, <=, >, <'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $tipo = $this->tipoRequerimientoService->actualizar($id, $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Tipo de requerimiento actualizado exitosamente',
                'data' => $tipo->load('categoria')
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el tipo de requerimiento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un tipo de requerimiento
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->tipoRequerimientoService->eliminar($id);

            return response()->json([
                'success' => true,
                'message' => 'Tipo de requerimiento eliminado exitosamente'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el tipo de requerimiento: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Desactivar un tipo de requerimiento (soft delete)
     *
     * @param int $id
     * @return JsonResponse
     */
    public function desactivar(int $id): JsonResponse
    {
        try {
            $tipo = $this->tipoRequerimientoService->desactivar($id);

            return response()->json([
                'success' => true,
                'message' => 'Tipo de requerimiento desactivado exitosamente',
                'data' => $tipo
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al desactivar el tipo de requerimiento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Activar un tipo de requerimiento
     *
     * @param int $id
     * @return JsonResponse
     */
    public function activar(int $id): JsonResponse
    {
        try {
            $tipo = $this->tipoRequerimientoService->activar($id);

            return response()->json([
                'success' => true,
                'message' => 'Tipo de requerimiento activado exitosamente',
                'data' => $tipo
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al activar el tipo de requerimiento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exportar tipos de requerimientos a Excel/CSV/PDF
     *
     * @param Request $request
     * @return mixed
     */
    public function exportar(Request $request)
    {
        try {
            $formato = $request->input('formato', 'xlsx');
            $filtros = [
                'search' => $request->input('search'),
                'categoria' => $request->input('categoria'),
                'activo' => $request->input('activo', true)
            ];

            // Obtener datos para exportar (sin paginación)
            $tipos = $this->tipoRequerimientoService->listar($filtros, 10000)->items();

            // Preparar datos para el array
            $datos = [];
            foreach ($tipos as $index => $tipo) {
                $datos[] = [
                    $index + 1,
                    $tipo->categoria_nombre ?? 'N/A',
                    $tipo->name ?? 'N/A',
                    $tipo->descripcion ?? 'N/A',
                    $tipo->obligatorio_default ? 'Sí' : 'No',
                    $tipo->permite_archivo ? 'Sí' : 'No',
                    $tipo->formato_aceptado ?? 'N/A',
                    $tipo->activo ? 'Activo' : 'Inactivo'
                ];
            }

            // Crear instancia del exportador
            $export = new TiposRequerimientosExport($datos);

            // Nombre del archivo
            $filename = 'tipos_requerimientos_' . date('Y-m-d_His');

            // Exportar según formato
            switch ($formato) {
                case 'csv':
                    return Excel::download($export, $filename . '.csv', \Maatwebsite\Excel\Excel::CSV, [
                        'Content-Type' => 'text/csv',
                    ]);
                    
                case 'pdf':
                    // Para PDF, usar una vista
                    $pdf = Pdf::loadView('exports.tipos_requerimientos_pdf', [
                        'tipos' => $tipos,
                        'fecha' => now()->format('d/m/Y H:i')
                    ]);
                    return $pdf->download($filename . '.pdf');
                    
                case 'xlsx':
                default:
                    return Excel::download($export, $filename . '.xlsx', \Maatwebsite\Excel\Excel::XLSX, [
                        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener estadísticas de tipos de requerimientos
     *
     * @return JsonResponse
     */
    public function estadisticas(): JsonResponse
    {
        try {
            $stats = $this->tipoRequerimientoService->obtenerEstadisticas();

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener lista de categorías disponibles
     *
     * @return JsonResponse
     */
    public function categorias(): JsonResponse
    {
        try {
            $categorias = $this->tipoRequerimientoService->obtenerCategorias();

            return response()->json([
                'success' => true,
                'data' => $categorias
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener categorías: ' . $e->getMessage()
            ], 500);
        }
    }
}
