<?php

namespace App\Services;

use App\Models\Miembro;
use App\Models\Ciudadano;
use App\Models\SolicitudComunitaria;
use App\Models\SolicitudCategoria;
use App\Models\SolicitudEstado;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class SolicitudPublicaService
{
    /**
     * Autenticar ciudadano mediante cédula y QR
     */
    public function autenticarCiudadano(string $numeroIdentificacion, string $urlQr)
    {
        // Extraer ID del miembro desde la URL del QR
        // URL esperada: http://dominio/verificar-credencial/{id}?signature=...
        if (!preg_match('/\/verificar-credencial\/(\d+)/', $urlQr, $matches)) {
            return [
                'success' => false,
                'message' => 'Código QR inválido'
            ];
        }

        $miembroId = $matches[1];

        // Verificar que la URL tenga firma válida
        $parsedUrl = parse_url($urlQr);
        $query = [];
        if (isset($parsedUrl['query'])) {
            parse_str($parsedUrl['query'], $query);
        }

        if (!isset($query['signature'])) {
            return [
                'success' => false,
                'message' => 'Código QR no contiene firma de seguridad'
            ];
        }

        // Buscar miembro con sus relaciones
        $miembro = Miembro::with(['ciudadano', 'junta', 'estado'])
            ->find($miembroId);

        if (!$miembro) {
            return [
                'success' => false,
                'message' => 'Credencial no encontrada'
            ];
        }

        // Verificar que el número de identificación coincida
        if ($miembro->ciudadano->numero_identificacion !== $numeroIdentificacion) {
            return [
                'success' => false,
                'message' => 'El número de identificación no coincide con la credencial'
            ];
        }

        // Verificar que el miembro esté activo
        if ($miembro->id_estado_miembro != 1) { // 1 = Activo
            return [
                'success' => false,
                'message' => 'La membresía no está activa. Por favor contacte a su junta'
            ];
        }

        // Verificar que el ciudadano exista y esté activo
        if (!$miembro->ciudadano) {
            return [
                'success' => false,
                'message' => 'Ciudadano no encontrado'
            ];
        }

        return [
            'success' => true,
            'message' => 'Autenticación exitosa',
            'data' => [
                'miembro_id' => $miembro->id,
                'ciudadano_id' => $miembro->ciudadano->id,
                'nombre_completo' => trim($miembro->ciudadano->{'1er_nombre'} . ' ' . 
                                         $miembro->ciudadano->{'2do_nombre'} . ' ' . 
                                         $miembro->ciudadano->{'1er_apellido'} . ' ' . 
                                         $miembro->ciudadano->{'2do_apellido'}),
                'numero_identificacion' => $miembro->ciudadano->numero_identificacion,
                'junta_principal' => [
                    'id' => $miembro->junta->id,
                    'nombre' => $miembro->junta->name
                ],
                'tipo_miembro' => $miembro->tipoMiembro->name ?? 'Miembro'
            ]
        ];
    }

    /**
     * Obtener juntas a las que pertenece el ciudadano
     */
    public function obtenerJuntasCiudadano(int $miembroId)
    {
        // Primero obtener el id_ciudadano del miembro
        $miembroPrincipal = Miembro::find($miembroId);
        
        if (!$miembroPrincipal) {
            return collect();
        }

        // Obtener todas las juntas del ciudadano
        $miembros = Miembro::with(['junta'])
            ->where('id_ciudadano', $miembroPrincipal->id_ciudadano)
            ->where('id_estado_miembro', 1)
            ->get();

        return $miembros->map(function($miembro) {
            return [
                'id' => $miembro->junta->id,
                'nombre' => $miembro->junta->name,
                'tipo' => $miembro->junta->id_tipo_junta == 1 ? 'JAL' : 'JAC',
                'direccion' => $miembro->junta->direccion ?? 'N/A'
            ];
        })->unique('id')->values();
    }

    /**
     * Crear solicitud pública
     */
    public function crearSolicitudPublica(array $datos, $archivos = null)
    {
        DB::beginTransaction();
        try {
            // Generar número de solicitud
            $datos['numero_solicitud'] = SolicitudComunitaria::generarNumeroSolicitud();

            // Obtener estado inicial
            $estadoInicial = SolicitudEstado::activos()->orderBy('orden')->first();
            $datos['estado_id'] = $estadoInicial->id;

            // Procesar archivos adjuntos
            if ($archivos && is_array($archivos)) {
                $adjuntosGuardados = $this->guardarAdjuntos($archivos, $datos['numero_solicitud']);
                $datos['adjuntos'] = $adjuntosGuardados;
            }

            // Crear solicitud
            $solicitud = SolicitudComunitaria::create($datos);

            DB::commit();
            return $solicitud->load(['categoria', 'estado', 'junta']);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Listar solicitudes del ciudadano
     */
    public function listarSolicitudesCiudadano(array $filtros, int $perPage = 15)
    {
        $query = SolicitudComunitaria::with([
            'junta',
            'categoria',
            'estado'
        ]);

        // Filtro obligatorio por ciudadano
        $query->where('ciudadano_id', $filtros['ciudadano_id']);

        // Filtros opcionales
        if (!empty($filtros['estado_id'])) {
            $query->where('estado_id', $filtros['estado_id']);
        }

        if (!empty($filtros['categoria_id'])) {
            $query->where('categoria_id', $filtros['categoria_id']);
        }

        if (!empty($filtros['junta_id'])) {
            $query->where('junta_id', $filtros['junta_id']);
        }

        // Búsqueda por texto (código o asunto)
        if (!empty($filtros['busqueda'])) {
            $busqueda = $filtros['busqueda'];
            $query->where(function($q) use ($busqueda) {
                $q->where('numero_solicitud', 'LIKE', "%{$busqueda}%")
                  ->orWhere('asunto', 'LIKE', "%{$busqueda}%");
            });
        }

        // Ordenamiento
        $orderBy = $filtros['orderBy'] ?? 'created_at';
        $orderDir = $filtros['orderDir'] ?? 'desc';
        $query->orderBy($orderBy, $orderDir);

        return $query->paginate($perPage);
    }

    /**
     * Obtener detalle de solicitud del ciudadano
     * El ciudadano puede ver solicitudes de las juntas donde es miembro
     */
    public function obtenerDetalleSolicitudCiudadano(int $id, int $ciudadanoId)
    {
        // Obtener IDs de las juntas donde el ciudadano es miembro activo
        $juntasIds = Miembro::where('id_ciudadano', $ciudadanoId)
            ->where('id_estado_miembro', 1)
            ->pluck('id_junta')
            ->toArray();
        
        $solicitud = SolicitudComunitaria::with([
            'junta',
            'ciudadano',
            'categoria',
            'estado',
            'seguimientos' => function($query) {
                $query->where('visible_solicitante', true)
                    ->orderBy('created_at', 'desc');
            },
            'seguimientos.usuario'
        ])
        ->where('id', $id)
        ->whereIn('junta_id', $juntasIds)
        ->firstOrFail();

        // Formatear respuesta
        return [
            'id' => $solicitud->id,
            'codigo' => $solicitud->numero_solicitud,
            'asunto' => $solicitud->asunto,
            'descripcion' => $solicitud->descripcion,
            'ubicacion' => $solicitud->ubicacion,
            'fecha_solicitud' => $solicitud->created_at,
            'ciudadano_id' => $solicitud->ciudadano_id,
            'calificacion' => $solicitud->calificacion,
            'comentario_calificacion' => $solicitud->comentario_calificacion,
            'estado' => [
                'id' => $solicitud->estado_id,
                'nombre' => $solicitud->estado->nombre ?? 'N/A'
            ],
            'junta' => [
                'id' => $solicitud->junta_id,
                'nombre' => $solicitud->junta->name ?? 'N/A'
            ],
            'categoria' => [
                'id' => $solicitud->categoria_id,
                'nombre' => $solicitud->categoria->nombre ?? 'N/A'
            ],
            'prioridad' => [
                'id' => $solicitud->prioridad,
                'nombre' => $this->obtenerNombrePrioridad($solicitud->prioridad)
            ],
            'adjuntos' => $solicitud->adjuntos ? collect($solicitud->adjuntos)->map(function($adjunto) {
                return [
                    'nombre_archivo' => $adjunto['nombre'] ?? $adjunto['nombre_archivo'] ?? 'Archivo',
                    'url' => Storage::url($adjunto['ruta'] ?? $adjunto['ruta_archivo'] ?? '')
                ];
            })->toArray() : [],
            'seguimientos_visibles' => $solicitud->seguimientos->map(function($seg) {
                return [
                    'fecha' => $seg->created_at,
                    'descripcion' => $seg->comentario ?? 'Sin comentario',
                    'usuario' => $seg->usuario->name ?? 'Sistema'
                ];
            })->toArray()
        ];
    }

    /**
     * Helper para obtener nombre de prioridad
     */
    private function obtenerNombrePrioridad($prioridad)
    {
        if (empty($prioridad)) {
            return 'Sin especificar';
        }
        
        $prioridades = [
            'baja' => 'Baja',
            'media' => 'Media',
            'alta' => 'Alta',
            'urgente' => 'Urgente'
        ];
        
        $prioridadLower = strtolower($prioridad);
        return $prioridades[$prioridadLower] ?? ucfirst($prioridad);
    }

    /**
     * Calificar solicitud resuelta
     */
    public function calificarSolicitudCiudadano(int $id, int $ciudadanoId, int $calificacion, ?string $comentario = null)
    {
        $solicitud = SolicitudComunitaria::where('id', $id)
            ->where('ciudadano_id', $ciudadanoId)
            ->firstOrFail();

        // Verificar que esté resuelta
        if (!$solicitud->estado || !$solicitud->estado->es_final) {
            return [
                'success' => false,
                'message' => 'Solo puede calificar solicitudes resueltas'
            ];
        }

        // Verificar que no esté ya calificada
        if ($solicitud->calificacion) {
            return [
                'success' => false,
                'message' => 'Esta solicitud ya ha sido calificada'
            ];
        }

        $solicitud->update([
            'calificacion' => $calificacion,
            'comentario_calificacion' => $comentario,
            'fecha_calificacion' => now()
        ]);

        return [
            'success' => true,
            'message' => '¡Gracias por su calificación!',
            'data' => $solicitud->fresh()
        ];
    }

    /**
     * Obtener estadísticas del ciudadano
     */
    public function obtenerEstadisticasCiudadano(int $ciudadanoId)
    {
        $query = SolicitudComunitaria::where('ciudadano_id', $ciudadanoId);

        // Contar por estados específicos
        $total = $query->count();
        
        // Estado 1 = Pendiente, 2 = En Proceso, 3 = Resuelta, 4 = Rechazada
        $pendientes = (clone $query)->where('estado_id', 1)->count();
        $enProceso = (clone $query)->where('estado_id', 2)->count();
        $resueltas = (clone $query)->where('estado_id', 3)->count();
        $rechazadas = (clone $query)->where('estado_id', 4)->count();
        
        $sinCalificar = (clone $query)
            ->where('estado_id', 3)
            ->whereNull('calificacion')
            ->count();
        
        return [
            'total' => $total,
            'pendientes' => $pendientes,
            'en_proceso' => $enProceso,
            'resueltas' => $resueltas,
            'rechazadas' => $rechazadas,
            'sin_calificar' => $sinCalificar
        ];
    }

    /**
     * Obtener catálogo público
     */
    public function getCatalogoPublico()
    {
        return [
            'categorias' => SolicitudCategoria::activas()->get(),
            'prioridades' => [
                ['value' => 'baja', 'label' => 'Baja'],
                ['value' => 'media', 'label' => 'Media'],
                ['value' => 'alta', 'label' => 'Alta'],
                ['value' => 'urgente', 'label' => 'Urgente']
            ]
        ];
    }

    /**
     * Guardar archivos adjuntos
     */
    private function guardarAdjuntos(array $archivos, string $numeroSolicitud): array
    {
        $rutas = [];
        
        foreach ($archivos as $archivo) {
            if ($archivo->isValid()) {
                $nombreOriginal = $archivo->getClientOriginalName();
                $extension = $archivo->getClientOriginalExtension();
                $nombreArchivo = $numeroSolicitud . '_' . time() . '_' . uniqid() . '.' . $extension;
                
                $ruta = $archivo->storeAs('solicitudes/adjuntos', $nombreArchivo, 'public');
                $rutas[] = Storage::url($ruta);
            }
        }
        
        return $rutas;
    }
}
