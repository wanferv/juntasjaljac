<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\SolicitudComunitariaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Exports\SolicitudesComunitariasExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class SolicitudComunitariaController extends Controller
{
    protected $solicitudService;

    public function __construct(SolicitudComunitariaService $solicitudService)
    {
        $this->solicitudService = $solicitudService;
    }

    /**
     * Obtener catálogo unificado
     */
    public function catalogo()
    {
        try {
            $catalogo = $this->solicitudService->getCatalogoVista();
            return response()->json([
                'success' => true,
                'data' => $catalogo
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener catálogo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener juntas disponibles según permisos del usuario
     */
    public function juntasDisponibles()
    {
        try {
            $user = Auth::user();
            $hasViewAll1 = $user->can('menu_juntas_1.view_all');
            $hasViewAll2 = $user->can('menu_juntas_2.view_all');

            $query = \App\Models\Junta::query();

            // Usuario sin permisos viewall: solo sus juntas asignadas
            if (!$hasViewAll1 && !$hasViewAll2) {
                $juntasIds = \App\Models\AccesoJunta::where('id_user', $user->id)
                    ->where(function($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    })
                    ->pluck('id_junta')
                    ->toArray();

                if (!empty($juntasIds)) {
                    $query->whereIn('id', $juntasIds);
                } else {
                    // Sin acceso a ninguna junta
                    $query->whereRaw('1 = 0');
                }

            // Usuario con viewall tipo 1: solo JAL (id_tipo_junta = 1)
            } elseif ($hasViewAll1 && !$hasViewAll2) {
                $query->where('id_tipo_junta', 1);

            // Usuario con viewall tipo 2: solo JAC (id_tipo_junta = 2)
            } elseif (!$hasViewAll1 && $hasViewAll2) {
                $query->where('id_tipo_junta', 2);
            }
            // Si tiene ambos permisos viewall, no se filtra (ve todas)

            $juntas = $query->select('id', 'name', 'id_tipo_junta')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'juntas' => $juntas,
                    'junta_activa' => session('active_junta_id'),
                    'puede_cambiar' => $hasViewAll1 || $hasViewAll2
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener juntas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Listar solicitudes con filtros
     */
    public function index(Request $request)
    {
        try {
            $filtros = $request->only([
                'numero_solicitud',
                'junta_id',
                'estado_id',
                'categoria_id',
                'prioridad',
                'ciudadano',
                'asignado_a',
                'fecha_desde',
                'fecha_hasta',
                'orderBy',
                'orderDir'
            ]);

            $perPage = $request->input('per_page', 15);
            $solicitudes = $this->solicitudService->listarSolicitudes($filtros, $perPage);

            return response()->json([
                'success' => true,
                'data' => $solicitudes->items(),
                'pagination' => [
                    'total' => $solicitudes->total(),
                    'per_page' => $solicitudes->perPage(),
                    'current_page' => $solicitudes->currentPage(),
                    'last_page' => $solicitudes->lastPage(),
                    'from' => $solicitudes->firstItem(),
                    'to' => $solicitudes->lastItem()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al listar solicitudes: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener detalle de una solicitud
     */
    public function show($id)
    {
        try {
            $solicitud = $this->solicitudService->obtenerDetalle($id);
            return response()->json([
                'success' => true,
                'data' => $solicitud
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener solicitud: ' . $e->getMessage()
            ], 404);
        }
    }

    /**
     * Crear nueva solicitud
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'junta_id' => 'nullable|exists:gj_ju_juntas,id',
            'ciudadano_id' => 'required|exists:gup_ciudadanos,id',
            'categoria_id' => 'required|exists:gup_sc_categorias,id',
            'asunto' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'ubicacion' => 'nullable|string|max:300',
            'latitud' => 'nullable|numeric|between:-90,90',
            'longitud' => 'nullable|numeric|between:-180,180',
            'prioridad' => 'nullable|in:baja,media,alta,urgente',
            'adjuntos.*' => 'nullable|file|max:10240' // 10MB max
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $datos = $validator->validated();
            $archivos = $request->hasFile('adjuntos') ? $request->file('adjuntos') : null;
            
            $solicitud = $this->solicitudService->crearSolicitud($datos, $archivos);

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
     * Actualizar solicitud
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'categoria_id' => 'sometimes|exists:gup_sc_categorias,id',
            'asunto' => 'sometimes|string|max:200',
            'descripcion' => 'sometimes|string',
            'ubicacion' => 'nullable|string|max:300',
            'latitud' => 'nullable|numeric|between:-90,90',
            'longitud' => 'nullable|numeric|between:-180,180',
            'prioridad' => 'nullable|in:baja,media,alta,urgente',
            'adjuntos.*' => 'nullable|file|max:10240'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $datos = $validator->validated();
            $archivos = $request->hasFile('adjuntos') ? $request->file('adjuntos') : null;
            
            $solicitud = $this->solicitudService->actualizarSolicitud($id, $datos, $archivos);

            return response()->json([
                'success' => true,
                'message' => 'Solicitud actualizada exitosamente',
                'data' => $solicitud
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar solicitud: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cambiar estado de solicitud
     */
    public function cambiarEstado(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'estado_id' => 'required|exists:gup_sc_estados,id',
            'comentario' => 'nullable|string',
            'adjuntos.*' => 'nullable|file|max:10240'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $archivos = $request->hasFile('adjuntos') ? $request->file('adjuntos') : null;
            
            $solicitud = $this->solicitudService->cambiarEstado(
                $id,
                $request->estado_id,
                Auth::id(),
                $request->comentario,
                $archivos
            );

            return response()->json([
                'success' => true,
                'message' => 'Estado cambiado exitosamente',
                'data' => $solicitud
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar estado: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Asignar solicitud a un usuario
     */
    public function asignar(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'usuario_id' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $solicitud = $this->solicitudService->asignarSolicitud(
                $id,
                $request->usuario_id,
                Auth::id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Solicitud asignada exitosamente',
                'data' => $solicitud
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al asignar solicitud: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calificar solicitud
     */
    public function calificar(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'calificacion' => 'required|integer|min:1|max:5',
            'comentario' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $solicitud = $this->solicitudService->calificarSolicitud(
                $id,
                $request->calificacion,
                $request->comentario
            );

            return response()->json([
                'success' => true,
                'message' => 'Solicitud calificada exitosamente',
                'data' => $solicitud
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al calificar solicitud: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener estadísticas
     */
    public function estadisticas()
    {
        try {
            $estadisticas = $this->solicitudService->obtenerEstadisticas();
            return response()->json([
                'success' => true,
                'data' => $estadisticas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar solicitud
     */
    public function destroy($id)
    {
        try {
            $this->solicitudService->eliminarSolicitud($id);
            return response()->json([
                'success' => true,
                'message' => 'Solicitud eliminada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar solicitud: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener seguimientos de una solicitud
     */
    public function obtenerSeguimientos($id)
    {
        try {
            $seguimientos = $this->solicitudService->obtenerSeguimientos($id);
            return response()->json([
                'success' => true,
                'data' => $seguimientos
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener seguimientos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Agregar seguimiento a una solicitud
     */
    public function agregarSeguimiento(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'comentario' => 'required|string',
            'visible_solicitante' => 'boolean',
            'adjuntos.*' => 'nullable|file|max:10240'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $archivos = $request->hasFile('adjuntos') ? $request->file('adjuntos') : null;
            
            $seguimiento = $this->solicitudService->agregarSeguimiento(
                $id,
                Auth::id(),
                $request->comentario,
                $request->boolean('visible_solicitante', true),
                $archivos
            );

            return response()->json([
                'success' => true,
                'message' => 'Seguimiento agregado exitosamente',
                'data' => $seguimiento
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al agregar seguimiento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exportar solicitudes a Excel
     */
    public function exportarExcel(Request $request)
    {
        try {
            $filtros = $request->only([
                'numero_solicitud',
                'estado_id',
                'categoria_id',
                'prioridad',
                'ciudadano',
                'asignado_a',
                'fecha_desde',
                'fecha_hasta',
                'orderBy',
                'orderDir'
            ]);

            $filename = 'solicitudes_comunitarias_' . date('Y-m-d_His') . '.xlsx';

            // Registrar en auditoría
            \App\Models\AuditLog::create([
                'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
                'channel' => 'api',
                'service' => 'SolicitudComunitaria',
                'operation' => 'export',
                'action' => 'export_excel',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => true,
                'changes' => [
                    'formato' => 'xlsx',
                    'filtros' => $filtros
                ],
            ]);
            
            return Excel::download(new SolicitudesComunitariasExport($filtros), $filename);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exportar solicitudes a PDF
     */
    public function exportarPdf(Request $request)
    {
        try {
            $filtros = $request->only([
                'numero_solicitud',
                'estado_id',
                'categoria_id',
                'prioridad',
                'ciudadano',
                'asignado_a',
                'fecha_desde',
                'fecha_hasta',
                'orderBy',
                'orderDir'
            ]);

            $solicitudes = (new SolicitudesComunitariasExport($filtros))->collection();

            // Registrar en auditoría
            \App\Models\AuditLog::create([
                'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
                'channel' => 'api',
                'service' => 'SolicitudComunitaria',
                'operation' => 'export',
                'action' => 'export_pdf',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => true,
                'changes' => [
                    'formato' => 'pdf',
                    'filtros' => $filtros
                ],
            ]);

            $pdf = Pdf::loadView('solicitudes.pdf', [
                'solicitudes' => $solicitudes,
                'fecha' => date('d/m/Y H:i')
            ])->setPaper('a4', 'landscape');

            return $pdf->download('solicitudes_comunitarias_' . date('Y-m-d_His') . '.pdf');
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generar sticker de radicado para una solicitud
     */
    public function generarSticker($id)
    {
        try {
            $solicitud = $this->solicitudService->obtenerDetalle($id);
            
            return view('solicitudes.sticker', [
                'solicitud' => $solicitud
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al generar sticker: ' . $e->getMessage()
            ], 500);
        }
    }
}
