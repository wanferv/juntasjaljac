<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Services\SolicitudPublicaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SolicitudPublicaApiController extends Controller
{
    protected $solicitudService;

    public function __construct(SolicitudPublicaService $solicitudService)
    {
        $this->solicitudService = $solicitudService;
    }

    /**
     * Obtener juntas del ciudadano autenticado
     */
    public function juntasCiudadano()
    {
        try {
            if (!session('portal_authenticated')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            $miembroId = session('portal_miembro_id');
            $juntas = $this->solicitudService->obtenerJuntasCiudadano($miembroId);

            return response()->json([
                'success' => true,
                'data' => $juntas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear nueva solicitud
     */
    public function crearSolicitud(Request $request)
    {
        try {
            if (!session('portal_authenticated')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            $validator = Validator::make($request->all(), [
                'junta_id' => 'required|exists:gj_ju_juntas,id',
                'categoria_id' => 'required|exists:gup_sc_categorias,id',
                'asunto' => 'required|string|max:200',
                'descripcion' => 'required|string',
                'ubicacion' => 'nullable|string|max:300',
                'latitud' => 'nullable|numeric|between:-90,90',
                'longitud' => 'nullable|numeric|between:-180,180',
                'prioridad' => 'nullable|in:baja,media,alta,urgente',
                'adjuntos.*' => 'nullable|file|max:10240'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $ciudadanoId = session('portal_ciudadano_id');
            $datos = $validator->validated();
            $datos['ciudadano_id'] = $ciudadanoId;

            $archivos = $request->hasFile('adjuntos') ? $request->file('adjuntos') : null;
            
            $solicitud = $this->solicitudService->crearSolicitudPublica($datos, $archivos);

            return response()->json([
                'success' => true,
                'message' => 'Solicitud creada exitosamente',
                'data' => $solicitud
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear solicitud: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Listar solicitudes del ciudadano
     */
    public function misSolicitudes(Request $request)
    {
        try {
            if (!session('portal_authenticated')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            $ciudadanoId = session('portal_ciudadano_id');
            $filtros = $request->only(['estado_id', 'categoria_id', 'junta_id', 'orderBy', 'orderDir', 'busqueda']);
            $filtros['ciudadano_id'] = $ciudadanoId;

            $perPage = $request->input('per_page', 15);
            $solicitudes = $this->solicitudService->listarSolicitudesCiudadano($filtros, $perPage);

            return response()->json([
                'success' => true,
                'data' => $solicitudes
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ver detalle de solicitud propia
     */
    public function verSolicitud($id)
    {
        try {
            if (!session('portal_authenticated')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            $ciudadanoId = session('portal_ciudadano_id');
            $solicitud = $this->solicitudService->obtenerDetalleSolicitudCiudadano($id, $ciudadanoId);

            return response()->json([
                'success' => true,
                'data' => $solicitud
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Calificar solicitud resuelta
     */
    public function calificarSolicitud(Request $request, $id)
    {
        try {
            if (!session('portal_authenticated')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            $validator = Validator::make($request->all(), [
                'calificacion' => 'required|integer|min:1|max:5',
                'comentario' => 'nullable|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $ciudadanoId = session('portal_ciudadano_id');
            $resultado = $this->solicitudService->calificarSolicitudCiudadano(
                $id,
                $ciudadanoId,
                $request->calificacion,
                $request->comentario
            );

            return response()->json($resultado);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener catálogo para formulario
     */
    public function catalogo()
    {
        try {
            $catalogo = $this->solicitudService->getCatalogoPublico();
            
            return response()->json([
                'success' => true,
                'data' => $catalogo
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
