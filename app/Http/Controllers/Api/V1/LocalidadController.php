<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\LocalidadService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Exception;

/**
 * @OA\Tag(
 *     name="Localidades",
 *     description="API para gestión de Localidades"
 * )
 */
class LocalidadController extends Controller
{
    protected $localidadService;

    public function __construct(LocalidadService $localidadService)
    {
        $this->localidadService = $localidadService;
        
        // Middlewares de autenticación y permisos
        $this->middleware('auth:sanctum');
        $this->middleware('permission:localidades.ver')->only(['index', 'show']);
        $this->middleware('permission:localidades.crear')->only(['store']);
        $this->middleware('permission:localidades.editar')->only(['update']);
        $this->middleware('permission:localidades.eliminar')->only(['destroy']);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/localidades",
     *     summary="Listar localidades con filtros y paginación",
     *     tags={"Localidades"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Búsqueda por nombre",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="id_ciudad",
     *         in="query",
     *         description="Filtrar por ciudad",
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
     *         description="Listado de localidades exitoso"
     *     ),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filtros = $request->only(['search', 'id_ciudad', 'order_by', 'order_dir']);
            $perPage = $request->input('per_page', 15);
            $localidades = $this->localidadService->listar($filtros, $perPage);

            return response()->json([
                'success' => true,
                'data' => $localidades,
                'message' => 'Localidades obtenidas exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las localidades',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/v1/localidades",
     *     summary="Crear una nueva localidad",
     *     tags={"Localidades"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","id_ciudad"},
     *             @OA\Property(property="name", type="string", example="Localidad Centro"),
     *             @OA\Property(property="id_ciudad", type="integer", example=890)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Localidad creada exitosamente"
     *     ),
     *     @OA\Response(response=422, description="Error de validación"),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:50',
            'id_ciudad' => 'required|integer|exists:gen_ciudades,id_ciudad',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $localidad = $this->localidadService->crear($request->all());

            return response()->json([
                'success' => true,
                'data' => $localidad,
                'message' => 'Localidad creada exitosamente'
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la localidad',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/v1/localidades/{id}",
     *     summary="Obtener una localidad por ID",
     *     tags={"Localidades"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la localidad",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Localidad obtenida exitosamente"
     *     ),
     *     @OA\Response(response=404, description="Localidad no encontrada"),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function show(int $id): JsonResponse
    {
        try {
            $localidad = $this->localidadService->obtenerPorId($id);

            if (!$localidad) {
                return response()->json([
                    'success' => false,
                    'message' => 'Localidad no encontrada'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $localidad,
                'message' => 'Localidad obtenida exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la localidad',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/v1/localidades/{id}",
     *     summary="Actualizar una localidad",
     *     tags={"Localidades"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la localidad",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="id_ciudad", type="integer")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Localidad actualizada exitosamente"
     *     ),
     *     @OA\Response(response=404, description="Localidad no encontrada"),
     *     @OA\Response(response=422, description="Error de validación"),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:50',
            'id_ciudad' => 'sometimes|required|integer|exists:gen_ciudades,id_ciudad',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $localidad = $this->localidadService->actualizar($id, $request->all());

            return response()->json([
                'success' => true,
                'data' => $localidad,
                'message' => 'Localidad actualizada exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la localidad',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/localidades/{id}",
     *     summary="Eliminar una localidad",
     *     tags={"Localidades"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la localidad",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Localidad eliminada exitosamente"
     *     ),
     *     @OA\Response(response=404, description="Localidad no encontrada"),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->localidadService->eliminar($id);

            return response()->json([
                'success' => true,
                'message' => 'Localidad eliminada exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la localidad',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
