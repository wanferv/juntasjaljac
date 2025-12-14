<?php

namespace App\Services;

use App\Models\Asignacion;
use App\Models\Ciudadano;
use App\Models\Comunidad;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Servicio para gestionar el historial de apoyos
 * Arquitectura SOA - Separación de lógica de negocio
 */
class HistorialApoyoService
{
    /**
     * Obtener historial de apoyos de un ciudadano
     * 
     * @param int $ciudadanoId
     * @return array
     */
    public function getHistorialCiudadano(int $ciudadanoId): array
    {
        try {
            // Verificar que el ciudadano existe
            $ciudadano = Ciudadano::findOrFail($ciudadanoId);

            // Obtener todas las asignaciones del ciudadano con relaciones
            $asignaciones = Asignacion::with([
                'oferta:id,nombre_servicio,descripcion',
                'postulacion:id,fecha_postulacion,id_estado',
                'postulacion.estado:id,name',
                'estadoAsignacion:id,name',
                'asignadoPor:id,name,email'
            ])
            ->where('id_ciudadano', $ciudadanoId)
            ->orderBy('fecha_asignacion', 'desc')
            ->get();

            // Calcular estadísticas
            $estadisticas = [
                'total_apoyos' => $asignaciones->count(),
                'total_monto' => $asignaciones->sum('monto_asignado'),
                'apoyos_activos' => $asignaciones->where('id_estado_asignacion', 1)->count(),
                'apoyos_finalizados' => $asignaciones->where('id_estado_asignacion', 3)->count(),
                'apoyos_cancelados' => $asignaciones->where('id_estado_asignacion', 4)->count(),
            ];

            // Formatear datos del ciudadano
            $datoCiudadano = [
                'id' => $ciudadano->id,
                'nombre_completo' => $this->getNombreCompletoC($ciudadano),
                'identificacion' => $ciudadano->numero_identificacion,
                'tipo_identificacion' => $ciudadano->tipoIdentificacion->name ?? 'N/A',
                'correo' => $ciudadano->correo_electronico ?? 'N/A',
                'telefono' => $ciudadano->telefono ?? 'N/A',
                'ciudad' => $ciudadano->ciudad->name ?? 'N/A',
            ];

            return [
                'success' => true,
                'data' => [
                    'ciudadano' => $datoCiudadano,
                    'asignaciones' => $asignaciones,
                    'estadisticas' => $estadisticas
                ]
            ];

        } catch (\Exception $e) {
            Log::error('Error obteniendo historial de ciudadano', [
                'ciudadano_id' => $ciudadanoId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Error al obtener el historial: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Obtener historial de apoyos de una comunidad
     * 
     * @param int $comunidadId
     * @return array
     */
    public function getHistorialComunidad(int $comunidadId): array
    {
        try {
            // Verificar que la comunidad existe
            $comunidad = Comunidad::findOrFail($comunidadId);

            // Obtener todas las asignaciones de la comunidad con relaciones
            $asignaciones = Asignacion::with([
                'oferta:id,nombre_servicio,descripcion',
                'postulacion:id,fecha_postulacion,id_estado',
                'postulacion.estado:id,name',
                'estadoAsignacion:id,name',
                'asignadoPor:id,name,email'
            ])
            ->where('id_comunidad', $comunidadId)
            ->orderBy('fecha_asignacion', 'desc')
            ->get();

            // Calcular estadísticas
            $estadisticas = [
                'total_apoyos' => $asignaciones->count(),
                'total_monto' => $asignaciones->sum('monto_asignado'),
                'apoyos_activos' => $asignaciones->where('id_estado_asignacion', 1)->count(),
                'apoyos_finalizados' => $asignaciones->where('id_estado_asignacion', 3)->count(),
                'apoyos_cancelados' => $asignaciones->where('id_estado_asignacion', 4)->count(),
            ];

            // Formatear datos de la comunidad
            $datoComunidad = [
                'id' => $comunidad->id,
                'nombre' => $comunidad->name,
                'tipo_comunidad' => $comunidad->tipoComunidad->name ?? 'N/A',
                'representante' => $comunidad->representante ?? 'N/A',
                'correo' => $comunidad->correo_contacto ?? 'N/A',
                'telefono' => $comunidad->telefono_contacto ?? 'N/A',
                'direccion' => $comunidad->direccion_sede ?? 'N/A',
                'personeria_juridica' => $comunidad->tiene_personeria_juridica ? 'Sí' : 'No',
            ];

            return [
                'success' => true,
                'data' => [
                    'comunidad' => $datoComunidad,
                    'asignaciones' => $asignaciones,
                    'estadisticas' => $estadisticas
                ]
            ];

        } catch (\Exception $e) {
            Log::error('Error obteniendo historial de comunidad', [
                'comunidad_id' => $comunidadId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Error al obtener el historial: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Obtener nombre completo del ciudadano
     * 
     * @param Ciudadano $ciudadano
     * @return string
     */
    private function getNombreCompletoC(Ciudadano $ciudadano): string
    {
        $partes = array_filter([
            $ciudadano->{'1er_nombre'},
            $ciudadano->{'2do_nombre'},
            $ciudadano->{'1er_apellido'},
            $ciudadano->{'2do_apellido'}
        ]);

        return implode(' ', array_map('ucwords', array_map('strtolower', $partes)));
    }
}
