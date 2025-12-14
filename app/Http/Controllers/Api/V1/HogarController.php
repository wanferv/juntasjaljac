<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\HogarService;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Exception;

class HogarController extends Controller
{
    protected HogarService $hogarService;

    public function __construct(HogarService $hogarService)
    {
        $this->hogarService = $hogarService;
    }

    /**
     * Obtener listado de todos los hogares con paginación y filtros
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            $search = $request->get('search') ?? '';
            $filters = $request->only(['id', 'cabeza_hogar', 'ciudad_id', 'num_miembros']);

            $hogares = $this->hogarService->getHogaresConPaginacion($perPage, $search, $filters);

            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => true,
                'changes' => json_encode([
                    'action' => 'listar_hogares',
                    'filtros' => $filters,
                    'busqueda' => $search,
                    'total_hogares' => $hogares->total()
                ])
            ]);

            return response()->json([
                'success' => true,
                'data' => $hogares,
                'message' => 'Hogares obtenidos exitosamente'
            ]);
        } catch (Exception $e) {
            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => false,
                'changes' => json_encode([
                    'action' => 'listar_hogares',
                    'error' => $e->getMessage()
                ])
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener hogares: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener hogares de un ciudadano específico
     */
    public function getHogaresPorCiudadano(int $ciudadanoId): JsonResponse
    {
        try {
            $hogares = $this->hogarService->getHogaresPorCiudadano($ciudadanoId);

            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => true,
                'changes' => json_encode([
                    'action' => 'consulta_hogares_ciudadano',
                    'ciudadano_id' => $ciudadanoId,
                    'total_hogares' => count($hogares)
                ])
            ]);

            return response()->json([
                'success' => true,
                'data' => $hogares,
                'message' => 'Hogares obtenidos exitosamente'
            ]);
        } catch (Exception $e) {
            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => false,
                'changes' => json_encode([
                    'action' => 'consulta_hogares_ciudadano',
                    'ciudadano_id' => $ciudadanoId,
                    'error' => $e->getMessage()
                ])
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener hogares: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear un nuevo hogar
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'id_cabeza_hogar' => 'required|integer|exists:gup_ciudadanos,id',
            'miembros' => 'sometimes|array',
            'miembros.*.id_ciudadano' => 'required_with:miembros|integer|exists:gup_ciudadanos,id',
            'miembros.*.id_tipo_miembro' => 'required_with:miembros|integer|exists:gup_h_tipos_miembros,id'
        ]);

        try {
            $hogar = $this->hogarService->crearHogar(
                $request->id_cabeza_hogar,
                $request->miembros ?? []
            );

            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => true,
                'changes' => json_encode([
                    'action' => 'crear_hogar',
                    'hogar_id' => $hogar->id,
                    'cabeza_hogar_id' => $request->id_cabeza_hogar,
                    'miembros_agregados' => count($request->miembros ?? [])
                ])
            ]);

            return response()->json([
                'success' => true,
                'data' => $hogar,
                'message' => 'Hogar creado exitosamente'
            ], 201);
        } catch (Exception $e) {
            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => false,
                'changes' => json_encode([
                    'action' => 'crear_hogar',
                    'error' => $e->getMessage(),
                    'datos' => $request->all()
                ])
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al crear hogar: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Agregar miembro a un hogar existente
     */
    public function agregarMiembro(Request $request, int $hogarId): JsonResponse
    {
        $request->validate([
            'id_ciudadano' => 'required|integer|exists:gup_ciudadanos,id',
            'id_tipo_miembro' => 'required|integer|exists:gup_h_tipos_miembros,id'
        ]);

        try {
            $miembro = $this->hogarService->agregarMiembroAHogar(
                $hogarId,
                $request->id_ciudadano,
                $request->id_tipo_miembro
            );

            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => true,
                'changes' => json_encode([
                    'action' => 'agregar_miembro_hogar',
                    'hogar_id' => $hogarId,
                    'ciudadano_id' => $request->id_ciudadano,
                    'tipo_miembro_id' => $request->id_tipo_miembro
                ])
            ]);

            return response()->json([
                'success' => true,
                'data' => $miembro,
                'message' => 'Miembro agregado exitosamente al hogar'
            ]);
        } catch (Exception $e) {
            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => false,
                'changes' => json_encode([
                    'action' => 'agregar_miembro_hogar',
                    'hogar_id' => $hogarId,
                    'error' => $e->getMessage(),
                    'datos' => $request->all()
                ])
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al agregar miembro: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Remover miembro de un hogar
     */
    public function removerMiembro(int $hogarId, int $ciudadanoId): JsonResponse
    {
        try {
            $resultado = $this->hogarService->removerMiembroDeHogar($hogarId, $ciudadanoId);

            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => true,
                'changes' => json_encode([
                    'action' => 'remover_miembro_hogar',
                    'hogar_id' => $hogarId,
                    'ciudadano_id' => $ciudadanoId
                ])
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Miembro removido exitosamente del hogar'
            ]);
        } catch (Exception $e) {
            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => false,
                'changes' => json_encode([
                    'action' => 'remover_miembro_hogar',
                    'hogar_id' => $hogarId,
                    'ciudadano_id' => $ciudadanoId,
                    'error' => $e->getMessage()
                ])
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al remover miembro: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Obtener miembros de un hogar
     */
    public function getMiembros(int $hogarId): JsonResponse
    {
        try {
            $miembros = $this->hogarService->getMiembrosHogar($hogarId);

            return response()->json([
                'success' => true,
                'data' => $miembros,
                'message' => 'Miembros obtenidos exitosamente'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener miembros: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Buscar ciudadanos
     */
    public function buscarCiudadanos(Request $request): JsonResponse
    {
        $request->validate([
            'q' => 'required|string|min:2'
        ]);

        try {
            $ciudadanos = $this->hogarService->buscarCiudadanos($request->q);

            return response()->json([
                'success' => true,
                'data' => $ciudadanos,
                'message' => 'Búsqueda realizada exitosamente'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en la búsqueda: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar hogar
     */
    public function destroy(int $hogarId): JsonResponse
    {
        try {
            $resultado = $this->hogarService->eliminarHogar($hogarId);

            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => true,
                'changes' => json_encode([
                    'action' => 'eliminar_hogar',
                    'hogar_id' => $hogarId
                ])
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Hogar eliminado exitosamente'
            ]);
        } catch (Exception $e) {
            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => false,
                'changes' => json_encode([
                    'action' => 'eliminar_hogar',
                    'hogar_id' => $hogarId,
                    'error' => $e->getMessage()
                ])
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar hogar: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Actualizar información del hogar
     */
    public function update(Request $request, $hogarId): JsonResponse
    {
        try {
            $request->validate([
                'cabeza_hogar_id' => 'sometimes|exists:gup_ciudadanos,id',
                'direccion' => 'sometimes|nullable|string|max:500',
                'observaciones' => 'sometimes|nullable|string',
                'activo' => 'sometimes|boolean'
            ]);

            $hogar = $this->hogarService->actualizarHogar($hogarId, $request->only([
                'cabeza_hogar_id', 'direccion', 'observaciones', 'activo'
            ]));

            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => true,
                'changes' => json_encode([
                    'action' => 'actualizar_hogar',
                    'hogar_id' => $hogarId,
                    'cambios' => $request->only(['cabeza_hogar_id', 'direccion', 'observaciones', 'activo'])
                ])
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Hogar actualizado exitosamente',
                'data' => $hogar
            ]);

        } catch (Exception $e) {
            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => false,
                'changes' => json_encode([
                    'action' => 'actualizar_hogar',
                    'hogar_id' => $hogarId,
                    'error' => $e->getMessage()
                ])
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar hogar: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Alternar estado del hogar (activo/inactivo)
     */
    public function toggleEstado($hogarId): JsonResponse
    {
        try {
            $hogar = $this->hogarService->toggleEstadoHogar($hogarId);

            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => true,
                'changes' => json_encode([
                    'action' => 'toggle_estado_hogar',
                    'hogar_id' => $hogarId,
                    'nuevo_estado' => $hogar->activo
                ])
            ]);

            return response()->json([
                'success' => true,
                'message' => $hogar->activo ? 'Hogar activado exitosamente' : 'Hogar desactivado exitosamente',
                'data' => $hogar
            ]);

        } catch (Exception $e) {
            AuditLog::create([
                'correlation_id' => Str::uuid(),
                'channel' => 'admin',
                'service' => 'Hogar',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name ?? 'Sistema',
                'client_ip' => request()->ip(),
                'route' => request()->route()->getName() ?? request()->path(),
                'method' => request()->method(),
                'success' => false,
                'changes' => json_encode([
                    'action' => 'toggle_estado_hogar',
                    'hogar_id' => $hogarId,
                    'error' => $e->getMessage()
                ])
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar estado del hogar: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Obtener información detallada del hogar para editar
     */
    public function show($hogarId): JsonResponse
    {
        try {
            $hogar = $this->hogarService->obtenerHogarPorId($hogarId);

            return response()->json([
                'success' => true,
                'data' => $hogar
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener hogar: ' . $e->getMessage()
            ], 404);
        }
    }
}