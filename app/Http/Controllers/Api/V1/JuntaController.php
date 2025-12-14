<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\JuntaService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;

/**
 * @OA\Tag(
 *     name="Juntas",
 *     description="API para gestión de Juntas de Acción Comunal (JAC) y Juntas Administradoras Locales (JAL)"
 * )
 */
class JuntaController extends Controller
{
    protected $juntaService;

    public function __construct(JuntaService $juntaService)
    {
        $this->juntaService = $juntaService;
        // Middleware de autenticación y permisos (siempre en español)
        $this->middleware('auth:sanctum');
        $this->middleware('permission:juntas.ver')->only(['index', 'show', 'estadisticas']);
        $this->middleware('permission:juntas.crear')->only(['store']);
        $this->middleware('permission:juntas.editar')->only(['update', 'cambiarEstado']);
        $this->middleware('permission:juntas.eliminar')->only(['destroy']);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/juntas",
     *     summary="Listar juntas con filtros y paginación",
     *     tags={"Juntas"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Búsqueda por nombre, dirección o tipo",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="id_tipo_junta",
     *         in="query",
     *         description="Filtrar por tipo de junta",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="id_estado_junta",
     *         in="query",
     *         description="Filtrar por estado",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="id_ciudad",
     *         in="query",
     *         description="Filtrar por ciudad",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="id_localidad",
     *         in="query",
     *         description="Filtrar por localidad",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Cantidad de registros por página",
     *         required=false,
     *         @OA\Schema(type="integer", default=15)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Listado de juntas exitoso",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string")
     *         )
     *     ),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        try {
            // Filtros permitidos
            $filtros = $request->only([
                'search', 'nombre', 'id_tipo_junta', 'id_estado_junta', 'id_ciudad', 'id_localidad', 'id_comuna', 'id_barrio', 'order_by', 'order_dir'
            ]);
            $perPage = (int) $request->input('per_page', 15);
            $juntas = $this->juntaService->listar($filtros, $perPage);
            return response()->json([
                'success' => true,
                'data' => $juntas,
                'message' => 'Juntas obtenidas exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las juntas',
                'error' => config('app.debug') ? $e->getMessage() : 'Ocurrió un error inesperado.'
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/v1/juntas",
     *     summary="Crear una nueva junta",
     *     tags={"Juntas"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","id_tipo_junta","direccion","id_ciudad","id_estado_junta"},
     *             @OA\Property(property="name", type="string", example="JAC Barrio El Refugio"),
     *             @OA\Property(property="id_tipo_junta", type="integer", example=2),
     *             @OA\Property(property="direccion", type="string", example="Calle 5 # 10-20"),
     *             @OA\Property(property="id_ciudad", type="integer", example=890),
     *             @OA\Property(property="id_comuna", type="integer", example=1),
     *             @OA\Property(property="id_barrio", type="integer", example=10),
     *             @OA\Property(property="id_localidad", type="integer", example=1),
     *             @OA\Property(property="id_estado_junta", type="integer", example=1),
     *             @OA\Property(property="lat", type="string", example="3.4516"),
     *             @OA\Property(property="log", type="string", example="-76.5320")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Junta creada exitosamente",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string")
     *         )
     *     ),
     *     @OA\Response(response=422, description="Error de validación"),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:191',
            'id_tipo_junta' => 'required|integer|exists:gj_ju_tipos_juntas,id',
            'direccion' => 'required|string|max:255',
            'id_ciudad' => 'required|integer|exists:gen_ciudades,id_ciudad',
            'id_comuna' => 'nullable|integer|exists:gen_comunas,id',
            'id_barrio' => 'nullable|integer|exists:gen_barrios,id',
            'id_vereda' => 'nullable|integer|exists:gen_veredas,id',
            'id_corregimiento' => 'nullable|integer|exists:gen_corregimientos,id',
            'id_zona' => 'nullable|integer|exists:gen_zonas,id',
            'id_localidad' => 'nullable|integer|exists:gj_ju_localidades,id',
            'id_estado_junta' => 'required|integer|exists:gj_ju_estado_juntas,id',
            'lat' => 'nullable|string|max:100',
            'log' => 'nullable|string|max:100',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }
        try {
            $datosSanitizados = $validator->validated();
            $junta = $this->juntaService->crear($datosSanitizados);
            return response()->json([
                'success' => true,
                'data' => $junta,
                'message' => 'Junta creada exitosamente'
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la junta',
                'error' => config('app.debug') ? $e->getMessage() : 'Ocurrió un error inesperado.'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/v1/juntas/{id}",
     *     summary="Obtener una junta por ID",
     *     tags={"Juntas"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la junta",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Junta obtenida exitosamente",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Junta no encontrada"),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function show(int $id): JsonResponse
    {
        try {
            $junta = $this->juntaService->obtenerPorId($id);
            if (!$junta) {
                return response()->json([
                    'success' => false,
                    'message' => 'Junta no encontrada'
                ], 404);
            }
            return response()->json([
                'success' => true,
                'data' => $junta,
                'message' => 'Junta obtenida exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la junta',
                'error' => config('app.debug') ? $e->getMessage() : 'Ocurrió un error inesperado.'
            ], 500);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/v1/juntas/{id}",
     *     summary="Actualizar una junta",
     *     tags={"Juntas"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la junta",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="id_tipo_junta", type="integer"),
     *             @OA\Property(property="direccion", type="string"),
     *             @OA\Property(property="id_estado_junta", type="integer")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Junta actualizada exitosamente"
     *     ),
     *     @OA\Response(response=404, description="Junta no encontrada"),
     *     @OA\Response(response=422, description="Error de validación"),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:191',
            'id_tipo_junta' => 'sometimes|required|integer|exists:gj_ju_tipos_juntas,id',
            'direccion' => 'sometimes|required|string|max:255',
            'id_ciudad' => 'sometimes|required|integer|exists:gen_ciudades,id_ciudad',
            'id_comuna' => 'nullable|integer|exists:gen_comunas,id',
            'id_barrio' => 'nullable|integer|exists:gen_barrios,id',
            'id_vereda' => 'nullable|integer|exists:gen_veredas,id',
            'id_corregimiento' => 'nullable|integer|exists:gen_corregimientos,id',
            'id_zona' => 'nullable|integer|exists:gen_zonas,id',
            'id_localidad' => 'nullable|integer|exists:gj_ju_localidades,id',
            'id_estado_junta' => 'sometimes|required|integer|exists:gj_ju_estado_juntas,id',
            'lat' => 'nullable|string|max:100',
            'log' => 'nullable|string|max:100',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }
        try {
            $datosSanitizados = $validator->validated();
            $junta = $this->juntaService->actualizar($id, $datosSanitizados);
            return response()->json([
                'success' => true,
                'data' => $junta,
                'message' => 'Junta actualizada exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la junta',
                'error' => config('app.debug') ? $e->getMessage() : 'Ocurrió un error inesperado.'
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/juntas/{id}",
     *     summary="Eliminar una junta",
     *     tags={"Juntas"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la junta",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Junta eliminada exitosamente"
     *     ),
     *     @OA\Response(response=404, description="Junta no encontrada"),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->juntaService->eliminar($id);
            return response()->json([
                'success' => true,
                'message' => 'Junta eliminada exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la junta',
                'error' => config('app.debug') ? $e->getMessage() : 'Ocurrió un error inesperado.'
            ], 500);
        }
    }

    /**
     * @OA\Patch(
     *     path="/api/v1/juntas/{id}/estado",
     *     summary="Cambiar el estado de una junta",
     *     tags={"Juntas"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la junta",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id_estado_junta"},
     *             @OA\Property(property="id_estado_junta", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Estado cambiado exitosamente"
     *     ),
     *     @OA\Response(response=422, description="Error de validación"),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function cambiarEstado(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'id_estado_junta' => 'required|integer|exists:gj_ju_estado_juntas,id',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }
        try {
            $junta = $this->juntaService->cambiarEstado($id, $validator->validated()['id_estado_junta']);
            return response()->json([
                'success' => true,
                'data' => $junta,
                'message' => 'Estado de la junta cambiado exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar el estado',
                'error' => config('app.debug') ? $e->getMessage() : 'Ocurrió un error inesperado.'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/v1/juntas/estadisticas",
     *     summary="Obtener estadísticas de juntas",
     *     tags={"Juntas"},
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Estadísticas obtenidas exitosamente"
     *     ),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function estadisticas(): JsonResponse
    {
        try {
            $estadisticas = $this->juntaService->obtenerEstadisticas();
            return response()->json([
                'success' => true,
                'data' => $estadisticas,
                'message' => 'Estadísticas obtenidas exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las estadísticas',
                'error' => config('app.debug') ? $e->getMessage() : 'Ocurrió un error inesperado.'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/v1/juntas/exportar",
     *     summary="Exportar juntas en diferentes formatos",
     *     tags={"Juntas"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="formato",
     *         in="query",
     *         description="Formato de exportación (excel, csv, pdf)",
     *         required=true,
     *         @OA\Schema(type="string", enum={"excel", "csv", "pdf"})
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Archivo exportado exitosamente"
     *     ),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function exportar(Request $request): mixed
    {
        try {
            $formato = $request->input('formato', 'excel');
            $filtros = $request->only([
                'search', 'id_tipo_junta', 'id_estado_junta', 'id_ciudad', 'id_localidad'
            ]);
            $nombreArchivo = 'juntas_' . date('Y-m-d_His');
            
            // Limpiar buffer de salida para evitar corrupción de archivos
            if (ob_get_length()) ob_end_clean();

            // Registrar en auditoría
            \App\Models\AuditLog::create([
                'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
                'channel' => 'api',
                'service' => 'Junta',
                'operation' => 'export',
                'action' => 'export',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => true,
                'changes' => [
                    'formato' => $formato,
                    'filtros' => $filtros
                ],
            ]);
            
            switch ($formato) {
                case 'excel':
                    return Excel::download(
                        new \App\Exports\JuntasExport($filtros),
                        $nombreArchivo . '.xlsx'
                    );
                case 'csv':
                    return Excel::download(
                        new \App\Exports\JuntasExport($filtros),
                        $nombreArchivo . '.csv',
                        \Maatwebsite\Excel\Excel::CSV
                    );
                case 'pdf':
                    // Eager loading para evitar N+1 en PDF
                    $juntas = $this->juntaService->listar($filtros, 1000)->items();
                    $pdf = Pdf::loadView('exports.juntas-pdf', compact('juntas'));
                    return $pdf->download($nombreArchivo . '.pdf');
                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Formato no soportado'
                    ], 400);
            }
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar los datos',
                'error' => config('app.debug') ? $e->getMessage() : 'Ocurrió un error inesperado.'
            ], 500);
        }
    }
}
