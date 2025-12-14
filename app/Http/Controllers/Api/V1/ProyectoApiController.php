<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ProyectoService;
use App\Models\ProyectoComunitario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProyectoApiController extends Controller
{
    protected $proyectoService;

    public function __construct(ProyectoService $proyectoService)
    {
        $this->proyectoService = $proyectoService;
    }

    /**
     * Listado público de proyectos
     * GET /api/v1/proyectos/publicos
     */
    public function publicos(Request $request)
    {
        try {
            $filters = array_merge($request->all(), ['visible_publico' => true]);
            $proyectos = $this->proyectoService->getProyectos($filters);
            
            return response()->json([
                'success' => true,
                'data' => $proyectos
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener proyectos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ver proyecto público
     * GET /api/v1/proyectos/publicos/{id}
     */
    public function showPublico($id)
    {
        try {
            $proyecto = ProyectoComunitario::publicos()
                ->with([
                    'junta:id,name',
                    'comunidad:id,name',
                    'categorias:id,nombre,icono,color',
                    'hitos',
                    'documentos' => function($q) {
                        $q->where('visible_publico', true);
                    }
                ])
                ->findOrFail($id);
            
            $estadisticas = $this->proyectoService->getEstadisticas($id);
            
            return response()->json([
                'success' => true,
                'data' => $proyecto,
                'estadisticas' => $estadisticas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Proyecto no encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Estadísticas de proyecto público
     * GET /api/v1/proyectos/publicos/{id}/estadisticas
     */
    public function estadisticas($id)
    {
        try {
            $estadisticas = $this->proyectoService->getEstadisticas($id);
            
            return response()->json([
                'success' => true,
                'data' => $estadisticas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Listado de proyectos (requiere autenticación)
     * GET /api/v1/proyectos
     */
    public function index(Request $request)
    {
        try {
            $proyectos = $this->proyectoService->getProyectos($request->all());
            
            return response()->json([
                'success' => true,
                'data' => $proyectos
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener proyectos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ver proyecto (requiere autenticación)
     * GET /api/v1/proyectos/{id}
     */
    public function show($id)
    {
        try {
            $proyecto = $this->proyectoService->getProyecto($id);
            $estadisticas = $this->proyectoService->getEstadisticas($id);
            
            return response()->json([
                'success' => true,
                'data' => $proyecto,
                'estadisticas' => $estadisticas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Proyecto no encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Crear proyecto
     * POST /api/v1/proyectos
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_junta' => 'required|exists:gj_juntas,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'estado' => 'required|in:planificacion,aprobado,en_ejecucion,pausado,completado,cancelado',
            'prioridad' => 'required|in:baja,media,alta,critica'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $proyecto = $this->proyectoService->crearProyecto(
                $request->all(),
                Auth::id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Proyecto creado exitosamente',
                'data' => $proyecto
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear proyecto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar proyecto
     * PUT /api/v1/proyectos/{id}
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_junta' => 'required|exists:gj_juntas,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $proyecto = $this->proyectoService->actualizarProyecto(
                $id,
                $request->all(),
                Auth::id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Proyecto actualizado exitosamente',
                'data' => $proyecto
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar proyecto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar proyecto
     * DELETE /api/v1/proyectos/{id}
     */
    public function destroy($id)
    {
        try {
            $this->proyectoService->eliminarProyecto($id, Auth::id());

            return response()->json([
                'success' => true,
                'message' => 'Proyecto eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar proyecto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cambiar estado del proyecto
     * PUT /api/v1/proyectos/{id}/estado
     */
    public function cambiarEstado(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'estado' => 'required|in:planificacion,aprobado,en_ejecucion,pausado,completado,cancelado'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Estado inválido',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $proyecto = $this->proyectoService->actualizarEstado(
                $id,
                $request->estado,
                Auth::id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Estado actualizado correctamente',
                'data' => $proyecto
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar estado',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar avance del proyecto
     * PUT /api/v1/proyectos/{id}/avance
     */
    public function actualizarAvance(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'porcentaje_avance' => 'required|integer|min:0|max:100',
            'descripcion' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $proyecto = $this->proyectoService->actualizarAvance(
                $id,
                $request->porcentaje_avance,
                Auth::id(),
                $request->descripcion
            );

            return response()->json([
                'success' => true,
                'message' => 'Avance actualizado correctamente',
                'data' => $proyecto
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar avance',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Agregar comentario
     * POST /api/v1/proyectos/{id}/comentarios
     */
    public function agregarComentario(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'comentario' => 'required|string|max:1000',
            'nombre_publico' => 'required_without:id_usuario|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->all();
            $data['id_usuario'] = Auth::id();
            $data['auto_aprobar'] = Auth::check();

            $comentario = $this->proyectoService->agregarComentario($id, $data);

            return response()->json([
                'success' => true,
                'message' => 'Comentario agregado exitosamente',
                'data' => $comentario
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al agregar comentario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calificar proyecto
     * POST /api/v1/proyectos/{id}/calificar
     */
    public function calificar(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'calificacion' => 'required|integer|between:1,5',
            'comentario_breve' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Debes iniciar sesión para calificar'
            ], 401);
        }

        try {
            $calificacion = $this->proyectoService->calificarProyecto(
                $id,
                $request->calificacion,
                Auth::id(),
                null,
                $request->comentario_breve
            );

            return response()->json([
                'success' => true,
                'message' => '¡Gracias por tu calificación!',
                'data' => $calificacion
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Subir documento
     * POST /api/v1/proyectos/{id}/documentos
     */
    public function subirDocumento(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'archivo' => 'required|file|max:10240',
            'tipo' => 'required|in:contrato,acta,presupuesto,plano,foto,informe,otro'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $documento = $this->proyectoService->subirDocumento(
                $id,
                $request->file('archivo'),
                $request->only(['nombre', 'descripcion', 'tipo', 'visible_publico']),
                Auth::id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Documento subido exitosamente',
                'data' => $documento
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al subir documento',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
