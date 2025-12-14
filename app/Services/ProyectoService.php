<?php

namespace App\Services;

use App\Models\ProyectoComunitario;
use App\Models\ProyectoComentario;
use App\Models\ProyectoCalificacion;
use App\Models\ProyectoSeguimiento;
use App\Models\ProyectoDocumento;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Exception;

class ProyectoService
{
    /**
     * Obtener proyectos con filtros y paginación
     */
    public function getProyectos($filters = [])
    {
        $query = ProyectoComunitario::with([
            'junta:id,name',
            'comunidad:id,name',
            'categorias:id,nombre,icono,color'
        ]);

        // Filtros
        if (!empty($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }

        if (!empty($filters['id_junta'])) {
            $query->where('id_junta', $filters['id_junta']);
        }
        
        // Filtro para múltiples juntas (usado en permisos)
        if (!empty($filters['juntas_ids']) && is_array($filters['juntas_ids'])) {
            $query->whereIn('id_junta', $filters['juntas_ids']);
        }

        if (!empty($filters['id_comunidad'])) {
            $query->where('id_comunidad', $filters['id_comunidad']);
        }

        if (!empty($filters['search'])) {
            $query->buscar($filters['search']);
        }

        if (isset($filters['visible_publico'])) {
            $query->where('visible_publico', $filters['visible_publico']);
        }

        if (!empty($filters['prioridad'])) {
            $query->where('prioridad', $filters['prioridad']);
        }

        // Ordenamiento
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $filters['per_page'] ?? 15;

        return $query->paginate($perPage);
    }

    /**
     * Obtener un proyecto por ID con todas sus relaciones
     */
    public function getProyecto($id)
    {
        return ProyectoComunitario::with([
            'junta',
            'comunidad',
            'hitos',
            'documentos',
            'comentarios.respuestas',
            'calificaciones',
            'seguimiento.usuario',
            'categorias',
            'creador',
            'actualizador'
        ])->findOrFail($id);
    }

    /**
     * Crear proyecto con seguimiento
     */
    public function crearProyecto(array $data, $userId)
    {
        return DB::transaction(function () use ($data, $userId) {
            $data['created_by'] = $userId;
            $data['updated_by'] = $userId;
            
            $proyecto = ProyectoComunitario::create($data);

            // Registrar en seguimiento
            ProyectoSeguimiento::create([
                'id_proyecto' => $proyecto->id,
                'tipo_evento' => 'creacion',
                'descripcion' => 'Proyecto creado: ' . $proyecto->titulo,
                'estado_nuevo' => $proyecto->estado,
                'realizado_por' => $userId,
                'created_at' => now()
            ]);

            // Sincronizar categorías si existen
            if (!empty($data['categorias'])) {
                $proyecto->categorias()->sync($data['categorias']);
            }

            return $proyecto->fresh(['junta', 'comunidad', 'categorias']);
        });
    }

    /**
     * Actualizar proyecto
     */
    public function actualizarProyecto($proyectoId, array $data, $userId)
    {
        return DB::transaction(function () use ($proyectoId, $data, $userId) {
            $proyecto = ProyectoComunitario::findOrFail($proyectoId);
            
            $data['updated_by'] = $userId;
            $proyecto->update($data);

            // Sincronizar categorías si existen
            if (isset($data['categorias'])) {
                $proyecto->categorias()->sync($data['categorias']);
            }

            // Registrar actualización
            ProyectoSeguimiento::create([
                'id_proyecto' => $proyecto->id,
                'tipo_evento' => 'actualizacion_avance',
                'descripcion' => 'Proyecto actualizado',
                'realizado_por' => $userId,
                'created_at' => now()
            ]);

            return $proyecto->fresh(['junta', 'comunidad', 'categorias']);
        });
    }

    /**
     * Actualizar estado del proyecto
     */
    public function actualizarEstado($proyectoId, $nuevoEstado, $userId)
    {
        return DB::transaction(function () use ($proyectoId, $nuevoEstado, $userId) {
            $proyecto = ProyectoComunitario::findOrFail($proyectoId);
            $estadoAnterior = $proyecto->estado;

            $proyecto->update([
                'estado' => $nuevoEstado,
                'updated_by' => $userId
            ]);

            // Si se completa, registrar fecha final
            if ($nuevoEstado === 'completado' && !$proyecto->fecha_fin_real) {
                $proyecto->update(['fecha_fin_real' => now()]);
            }

            // Registrar cambio
            ProyectoSeguimiento::create([
                'id_proyecto' => $proyecto->id,
                'tipo_evento' => 'cambio_estado',
                'descripcion' => "Estado cambiado de {$estadoAnterior} a {$nuevoEstado}",
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => $nuevoEstado,
                'realizado_por' => $userId,
                'created_at' => now()
            ]);

            return $proyecto->fresh();
        });
    }

    /**
     * Actualizar porcentaje de avance
     */
    public function actualizarAvance($proyectoId, $nuevoAvance, $userId, $descripcion = null)
    {
        return DB::transaction(function () use ($proyectoId, $nuevoAvance, $userId, $descripcion) {
            $proyecto = ProyectoComunitario::findOrFail($proyectoId);
            $avanceAnterior = $proyecto->porcentaje_avance;

            $proyecto->update([
                'porcentaje_avance' => $nuevoAvance,
                'updated_by' => $userId
            ]);

            // Si llega al 100%, cambiar estado a completado
            if ($nuevoAvance >= 100 && $proyecto->estado !== 'completado') {
                $proyecto->update([
                    'estado' => 'completado',
                    'fecha_fin_real' => now()
                ]);
            }

            $desc = $descripcion ?? "Avance actualizado del {$avanceAnterior}% al {$nuevoAvance}%";

            ProyectoSeguimiento::create([
                'id_proyecto' => $proyecto->id,
                'tipo_evento' => 'actualizacion_avance',
                'descripcion' => $desc,
                'avance_anterior' => $avanceAnterior,
                'avance_nuevo' => $nuevoAvance,
                'realizado_por' => $userId,
                'created_at' => now()
            ]);

            return $proyecto->fresh();
        });
    }

    /**
     * Agregar comentario con moderación opcional
     */
    public function agregarComentario($proyectoId, array $data)
    {
        $autoAprobar = $data['auto_aprobar'] ?? false;

        $comentario = ProyectoComentario::create([
            'id_proyecto' => $proyectoId,
            'id_usuario' => $data['id_usuario'] ?? null,
            'id_ciudadano' => $data['id_ciudadano'] ?? null,
            'comentario' => $data['comentario'],
            'nombre_publico' => $data['nombre_publico'] ?? null,
            'email' => $data['email'] ?? null,
            'aprobado' => $autoAprobar,
            'id_comentario_padre' => $data['id_comentario_padre'] ?? null
        ]);

        return $comentario->fresh(['usuario', 'ciudadano']);
    }

    /**
     * Aprobar comentario
     */
    public function aprobarComentario($comentarioId)
    {
        $comentario = ProyectoComentario::findOrFail($comentarioId);
        $comentario->update(['aprobado' => true]);
        return $comentario;
    }

    /**
     * Rechazar/eliminar comentario
     */
    public function rechazarComentario($comentarioId)
    {
        $comentario = ProyectoComentario::findOrFail($comentarioId);
        $comentario->delete();
        return true;
    }

    /**
     * Calificar proyecto
     */
    public function calificarProyecto($proyectoId, $calificacion, $userId = null, $ciudadanoId = null, $comentarioBrev = null)
    {
        // Validar calificación
        if ($calificacion < 1 || $calificacion > 5) {
            throw new Exception('La calificación debe estar entre 1 y 5');
        }

        // Verificar que no haya calificado antes
        $existe = ProyectoCalificacion::where('id_proyecto', $proyectoId)
            ->where(function ($q) use ($userId, $ciudadanoId) {
                if ($userId) {
                    $q->where('id_usuario', $userId);
                } elseif ($ciudadanoId) {
                    $q->where('id_ciudadano', $ciudadanoId);
                }
            })
            ->exists();

        if ($existe) {
            throw new Exception('Ya has calificado este proyecto anteriormente');
        }

        return ProyectoCalificacion::create([
            'id_proyecto' => $proyectoId,
            'id_usuario' => $userId,
            'id_ciudadano' => $ciudadanoId,
            'calificacion' => $calificacion,
            'comentario_breve' => $comentarioBrev,
            'ip_address' => request()->ip()
        ]);
    }

    /**
     * Subir documento al proyecto
     */
    public function subirDocumento($proyectoId, $file, array $data, $userId)
    {
        return DB::transaction(function () use ($proyectoId, $file, $data, $userId) {
            // Guardar archivo
            $path = $file->store('proyectos/' . $proyectoId, 'public');

            $documento = ProyectoDocumento::create([
                'id_proyecto' => $proyectoId,
                'nombre' => $data['nombre'] ?? $file->getClientOriginalName(),
                'descripcion' => $data['descripcion'] ?? null,
                'tipo' => $data['tipo'] ?? 'otro',
                'ruta_archivo' => $path,
                'mime_type' => $file->getMimeType(),
                'tamanio' => $file->getSize(),
                'visible_publico' => $data['visible_publico'] ?? false,
                'uploaded_by' => $userId
            ]);

            // Registrar en seguimiento
            ProyectoSeguimiento::create([
                'id_proyecto' => $proyectoId,
                'tipo_evento' => 'nuevo_documento',
                'descripcion' => 'Documento agregado: ' . $documento->nombre,
                'realizado_por' => $userId,
                'created_at' => now()
            ]);

            return $documento;
        });
    }

    /**
     * Eliminar documento
     */
    public function eliminarDocumento($documentoId, $userId)
    {
        return DB::transaction(function () use ($documentoId, $userId) {
            $documento = ProyectoDocumento::findOrFail($documentoId);
            
            // Eliminar archivo del storage
            if (Storage::disk('public')->exists($documento->ruta_archivo)) {
                Storage::disk('public')->delete($documento->ruta_archivo);
            }

            $proyectoId = $documento->id_proyecto;
            $nombreDoc = $documento->nombre;
            
            $documento->delete();

            // Registrar en seguimiento
            ProyectoSeguimiento::create([
                'id_proyecto' => $proyectoId,
                'tipo_evento' => 'actualizacion_avance',
                'descripcion' => 'Documento eliminado: ' . $nombreDoc,
                'realizado_por' => $userId,
                'created_at' => now()
            ]);

            return true;
        });
    }

    /**
     * Obtener estadísticas del proyecto
     */
    public function getEstadisticas($proyectoId)
    {
        $proyecto = ProyectoComunitario::with(['calificaciones', 'comentarios', 'hitos', 'documentos'])
            ->findOrFail($proyectoId);

        $hitosCompletados = $proyecto->hitos->where('completado', true)->count();
        $totalHitos = $proyecto->hitos->count();

        return [
            'calificacion_promedio' => $proyecto->calificacion_promedio,
            'total_calificaciones' => $proyecto->calificaciones->count(),
            'total_comentarios' => $proyecto->comentarios->count(),
            'total_documentos' => $proyecto->documentos->count(),
            'porcentaje_avance' => $proyecto->porcentaje_avance,
            'presupuesto_ejecutado_porcentaje' => $proyecto->presupuesto_ejecutado_porcentaje,
            'hitos_completados' => $hitosCompletados,
            'total_hitos' => $totalHitos,
            'porcentaje_hitos' => $totalHitos > 0 ? round(($hitosCompletados / $totalHitos) * 100, 1) : 0
        ];
    }

    /**
     * Eliminar proyecto (soft delete)
     */
    public function eliminarProyecto($proyectoId, $userId)
    {
        return DB::transaction(function () use ($proyectoId, $userId) {
            $proyecto = ProyectoComunitario::findOrFail($proyectoId);
            
            // Registrar antes de eliminar
            ProyectoSeguimiento::create([
                'id_proyecto' => $proyecto->id,
                'tipo_evento' => 'finalizacion',
                'descripcion' => 'Proyecto eliminado: ' . $proyecto->titulo,
                'realizado_por' => $userId,
                'created_at' => now()
            ]);

            $proyecto->delete();
            return true;
        });
    }
}
