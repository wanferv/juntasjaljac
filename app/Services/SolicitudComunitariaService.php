<?php

namespace App\Services;

use App\Models\SolicitudComunitaria;
use App\Models\SolicitudCategoria;
use App\Models\SolicitudEstado;
use App\Models\SolicitudSeguimiento;
use App\Models\SolicitudNotificacion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class SolicitudComunitariaService
{
    /**
     * Obtener catálogo unificado para la vista
     */
    public function getCatalogoVista()
    {
        return [
            'categorias' => SolicitudCategoria::activas()->get(),
            'estados' => SolicitudEstado::activos()->get(),
            'prioridades' => [
                ['value' => 'baja', 'label' => 'Baja'],
                ['value' => 'media', 'label' => 'Media'],
                ['value' => 'alta', 'label' => 'Alta'],
                ['value' => 'urgente', 'label' => 'Urgente']
            ]
        ];
    }

    /**
     * Listar solicitudes con filtros y paginación
     */
    public function listarSolicitudes(array $filtros = [], int $perPage = 15)
    {
        $query = SolicitudComunitaria::with([
            'junta:id,name,id_tipo_junta',
            'ciudadano:id,1er_nombre,2do_nombre,1er_apellido,2do_apellido,numero_identificacion',
            'categoria:id,nombre,color,icono',
            'estado:id,nombre,color',
            'asignado:id,name,email'
        ]);

        // Filtro de junta: si viene del frontend usar ese, sino aplicar filtro automático por permisos
        if (!empty($filtros['junta_id'])) {
            // Usar filtro específico del frontend
            $query->where('junta_id', $filtros['junta_id']);
        } else {
            // Si no hay filtro específico, aplicar filtro automático según permisos
            $this->aplicarFiltroJuntas($query);
        }

        // Aplicar filtros

        if (!empty($filtros['numero_solicitud'])) {
            $query->where('numero_solicitud', 'like', '%' . $filtros['numero_solicitud'] . '%');
        }

        if (!empty($filtros['estado_id'])) {
            $query->where('estado_id', $filtros['estado_id']);
        }

        if (!empty($filtros['categoria_id'])) {
            $query->where('categoria_id', $filtros['categoria_id']);
        }

        if (!empty($filtros['prioridad'])) {
            $query->where('prioridad', $filtros['prioridad']);
        }

        if (!empty($filtros['ciudadano'])) {
            $query->whereHas('ciudadano', function($q) use ($filtros) {
                $q->where('1er_nombre', 'like', '%' . $filtros['ciudadano'] . '%')
                  ->orWhere('1er_apellido', 'like', '%' . $filtros['ciudadano'] . '%')
                  ->orWhere('numero_identificacion', 'like', '%' . $filtros['ciudadano'] . '%');
            });
        }

        if (!empty($filtros['asignado_a'])) {
            $query->where('asignado_a', $filtros['asignado_a']);
        }

        if (!empty($filtros['fecha_desde'])) {
            $query->whereDate('created_at', '>=', $filtros['fecha_desde']);
        }

        if (!empty($filtros['fecha_hasta'])) {
            $query->whereDate('created_at', '<=', $filtros['fecha_hasta']);
        }

        // Ordenamiento
        $orderBy = $filtros['orderBy'] ?? 'created_at';
        $orderDir = $filtros['orderDir'] ?? 'desc';
        $query->orderBy($orderBy, $orderDir);

        return $query->paginate($perPage);
    }

    /**
     * Crear una nueva solicitud
     */
    public function crearSolicitud(array $datos, ?array $archivos = null)
    {
        DB::beginTransaction();
        try {
            // Generar número de solicitud
            $datos['numero_solicitud'] = SolicitudComunitaria::generarNumeroSolicitud();

            // Asignar junta del contexto actual (si no viene especificada)
            if (empty($datos['junta_id'])) {
                $datos['junta_id'] = $this->obtenerJuntaActual();
            }

            // Obtener estado inicial
            $estadoInicial = SolicitudEstado::activos()->orderBy('orden')->first();
            $datos['estado_id'] = $estadoInicial->id;

            // Procesar archivos adjuntos
            if ($archivos && count($archivos) > 0) {
                $datos['adjuntos'] = $this->guardarAdjuntos($archivos, $datos['numero_solicitud']);
            }

            $solicitud = SolicitudComunitaria::create($datos);

            // Crear seguimiento inicial
            SolicitudSeguimiento::create([
                'solicitud_id' => $solicitud->id,
                'usuario_id' => Auth::id() ?? $datos['ciudadano_id'],
                'estado_nuevo_id' => $estadoInicial->id,
                'comentario' => 'Solicitud creada',
                'visible_solicitante' => true
            ]);

            // Crear notificación
            SolicitudNotificacion::create([
                'solicitud_id' => $solicitud->id,
                'ciudadano_id' => $datos['ciudadano_id'],
                'tipo' => 'creacion',
                'titulo' => 'Solicitud creada exitosamente',
                'mensaje' => "Su solicitud #{$solicitud->numero_solicitud} ha sido registrada correctamente."
            ]);

            DB::commit();
            return $solicitud->load(['ciudadano', 'categoria', 'estado']);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Actualizar una solicitud
     */
    public function actualizarSolicitud($id, array $datos, ?array $archivos = null)
    {
        DB::beginTransaction();
        try {
            $solicitud = SolicitudComunitaria::findOrFail($id);

            // Procesar archivos adjuntos
            if ($archivos && count($archivos) > 0) {
                $nuevosAdjuntos = $this->guardarAdjuntos($archivos, $solicitud->numero_solicitud);
                $adjuntosActuales = $solicitud->adjuntos ?? [];
                $datos['adjuntos'] = array_merge($adjuntosActuales, $nuevosAdjuntos);
            }

            $solicitud->update($datos);

            DB::commit();
            return $solicitud->load(['ciudadano', 'categoria', 'estado']);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Cambiar estado de una solicitud
     */
    public function cambiarEstado($id, $nuevoEstadoId, $usuarioId, ?string $comentario = null, ?array $archivos = null)
    {
        DB::beginTransaction();
        try {
            $solicitud = SolicitudComunitaria::findOrFail($id);
            
            $adjuntosRutas = null;
            if ($archivos && count($archivos) > 0) {
                $adjuntosRutas = $this->guardarAdjuntos($archivos, $solicitud->numero_solicitud);
            }

            $solicitud->cambiarEstado($nuevoEstadoId, $usuarioId, $comentario, $adjuntosRutas);

            DB::commit();
            return $solicitud->fresh(['estado', 'seguimientos.usuario', 'seguimientos.estadoNuevo']);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Asignar solicitud a un usuario
     */
    public function asignarSolicitud($id, $usuarioId, $asignadoPor)
    {
        DB::beginTransaction();
        try {
            $solicitud = SolicitudComunitaria::findOrFail($id);
            
            $solicitud->update([
                'asignado_a' => $usuarioId,
                'fecha_asignacion' => now()
            ]);

            // Crear seguimiento
            SolicitudSeguimiento::create([
                'solicitud_id' => $solicitud->id,
                'usuario_id' => $asignadoPor,
                'estado_anterior_id' => $solicitud->estado_id,
                'estado_nuevo_id' => $solicitud->estado_id,
                'comentario' => 'Solicitud asignada a ' . $solicitud->asignado->name,
                'visible_solicitante' => true
            ]);

            // Notificación al ciudadano
            SolicitudNotificacion::create([
                'solicitud_id' => $solicitud->id,
                'ciudadano_id' => $solicitud->ciudadano_id,
                'tipo' => 'asignacion',
                'titulo' => 'Solicitud asignada',
                'mensaje' => "Su solicitud #{$solicitud->numero_solicitud} ha sido asignada a un funcionario para su atención."
            ]);

            DB::commit();
            return $solicitud->fresh(['asignado']);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Calificar una solicitud
     */
    public function calificarSolicitud($id, int $calificacion, ?string $comentario = null)
    {
        $solicitud = SolicitudComunitaria::findOrFail($id);
        
        $solicitud->update([
            'calificacion' => $calificacion,
            'comentario_calificacion' => $comentario,
            'fecha_calificacion' => now()
        ]);

        return $solicitud;
    }

    /**
     * Obtener detalle de solicitud con toda la información
     */
    public function obtenerDetalle($id)
    {
        return SolicitudComunitaria::with([
            'ciudadano',
            'categoria',
            'estado',
            'asignado',
            'seguimientos.usuario',
            'seguimientos.estadoAnterior',
            'seguimientos.estadoNuevo'
        ])->findOrFail($id);
    }

    /**
     * Obtener estadísticas del dashboard
     */
    public function obtenerEstadisticas()
    {
        // Crear query base con filtro de juntas
        $queryBase = function() {
            $query = SolicitudComunitaria::query();
            $this->aplicarFiltroJuntas($query);
            return $query;
        };

        return [
            'total' => $queryBase()->count(),
            'activas' => $queryBase()->activas()->count(),
            'por_estado' => $queryBase()->select('estado_id', DB::raw('count(*) as total'))
                ->groupBy('estado_id')
                ->with('estado:id,nombre,color')
                ->get(),
            'por_categoria' => $queryBase()->select('categoria_id', DB::raw('count(*) as total'))
                ->groupBy('categoria_id')
                ->with('categoria:id,nombre,color')
                ->get(),
            'por_prioridad' => $queryBase()->select('prioridad', DB::raw('count(*) as total'))
                ->groupBy('prioridad')
                ->get()
        ];
    }

    /**
     * Guardar archivos adjuntos
     */
    private function guardarAdjuntos(array $archivos, string $numeroSolicitud): array
    {
        $rutas = [];
        
        foreach ($archivos as $archivo) {
            if ($archivo instanceof UploadedFile && $archivo->isValid()) {
                $nombreOriginal = $archivo->getClientOriginalName();
                $extension = $archivo->getClientOriginalExtension();
                $nombreArchivo = time() . '_' . uniqid() . '.' . $extension;
                
                $ruta = $archivo->storeAs(
                    'solicitudes/' . $numeroSolicitud,
                    $nombreArchivo,
                    'public'
                );
                
                $rutas[] = [
                    'nombre_original' => $nombreOriginal,
                    'nombre_archivo' => $nombreArchivo,
                    'ruta' => $ruta,
                    'url' => Storage::url($ruta),
                    'tipo' => $archivo->getMimeType(),
                    'tamano' => $archivo->getSize()
                ];
            }
        }
        
        return $rutas;
    }

    /**
     * Eliminar una solicitud
     */
    public function eliminarSolicitud($id)
    {
        $solicitud = SolicitudComunitaria::findOrFail($id);
        
        // Eliminar archivos adjuntos
        if ($solicitud->adjuntos && is_array($solicitud->adjuntos)) {
            foreach ($solicitud->adjuntos as $adjunto) {
                if (isset($adjunto['ruta'])) {
                    Storage::disk('public')->delete($adjunto['ruta']);
                }
            }
        }
        
        return $solicitud->delete();
    }

    /**
     * Obtener seguimientos de una solicitud
     */
    public function obtenerSeguimientos($id)
    {
        $solicitud = SolicitudComunitaria::findOrFail($id);
        
        return SolicitudSeguimiento::where('solicitud_id', $id)
            ->with([
                'usuario:id,name,email',
                'estadoAnterior:id,nombre,color',
                'estadoNuevo:id,nombre,color'
            ])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Agregar un seguimiento a una solicitud
     */
    public function agregarSeguimiento($id, $usuarioId, string $comentario, bool $visibleSolicitante = true, ?array $archivos = null)
    {
        $solicitud = SolicitudComunitaria::findOrFail($id);
        
        DB::beginTransaction();
        try {
            // Procesar archivos si existen
            $adjuntosGuardados = [];
            if ($archivos && is_array($archivos)) {
                $adjuntosGuardados = $this->guardarAdjuntos($archivos, "SEG-{$id}-" . time());
            }
            
            // Crear seguimiento
            $seguimiento = SolicitudSeguimiento::create([
                'solicitud_id' => $id,
                'usuario_id' => $usuarioId,
                'estado_anterior_id' => $solicitud->estado_id,
                'estado_nuevo_id' => $solicitud->estado_id,
                'comentario' => $comentario,
                'adjuntos' => !empty($adjuntosGuardados) ? $adjuntosGuardados : null,
                'visible_solicitante' => $visibleSolicitante
            ]);
            
            DB::commit();
            return $seguimiento->load(['usuario', 'estadoAnterior', 'estadoNuevo']);
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Aplicar filtro de juntas según permisos del usuario autenticado
     */
    private function aplicarFiltroJuntas($query)
    {
        if (!Auth::check()) {
            return $query;
        }

        $user = Auth::user();
        $hasViewAll1 = $user->can('menu_juntas_1.view_all');
        $hasViewAll2 = $user->can('menu_juntas_2.view_all');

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
                $query->whereIn('junta_id', $juntasIds);
            } else {
                // Sin acceso a ninguna junta: no mostrar nada
                $query->whereRaw('1 = 0');
            }

        // Usuario con viewall tipo 1: solo JAL (id_tipo_junta = 1)
        } elseif ($hasViewAll1 && !$hasViewAll2) {
            $query->whereHas('junta', function($q) {
                $q->where('id_tipo_junta', 1);
            });

        // Usuario con viewall tipo 2: solo JAC (id_tipo_junta = 2)
        } elseif (!$hasViewAll1 && $hasViewAll2) {
            $query->whereHas('junta', function($q) {
                $q->where('id_tipo_junta', 2);
            });
        }
        // Si tiene ambos permisos viewall, no se filtra (ve todo)

        return $query;
    }

    /**
     * Obtener junta_id del usuario autenticado según contexto
     */
    public function obtenerJuntaActual()
    {
        if (!Auth::check()) {
            return null;
        }

        // Prioridad 1: Junta seleccionada en sesión (si existe selector de juntas)
        if (session()->has('junta_seleccionada_id')) {
            return session('junta_seleccionada_id');
        }

        // Prioridad 2: Primera junta asignada al usuario
        $user = Auth::user();
        $primeraJunta = \App\Models\AccesoJunta::where('id_user', $user->id)
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            })
            ->first();

        return $primeraJunta ? $primeraJunta->id_junta : null;
    }
}
