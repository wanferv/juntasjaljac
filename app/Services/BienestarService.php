<?php

namespace App\Services;

use App\Models\Ciudadano;
use App\Models\DatoCiudadano;
use App\Models\Junta;
use Illuminate\Support\Facades\DB;

class BienestarService
{
    /**
     * Obtener listado de ciudadanos con su indicador de bienestar calculado
     */
    public function listarIndicadores($filtros = [], $perPage = 15)
    {
        $query = Ciudadano::query()
            ->select(
                'gup_ciudadanos.id',
                'gup_ciudadanos.1er_nombre',
                'gup_ciudadanos.1er_apellido',
                'gup_ciudadanos.numero_identificacion',
                'gup_ciudadanos.email',
                'gup_ciudadanos.numero_contacto'
            )
            // Subquery para sumar ponderaciones (Indicador de Privación)
            ->addSelect(['indicador_privacion' => function ($q) {
                $q->selectRaw('COALESCE(SUM(op.ponderacion), 0)')
                  ->from('gup_dt_datos_ciudadanos as dt')
                  ->join('gup_dt_opciones_tipos_datos_ciudadanos as op', 'dt.valor_opcion', '=', 'op.id')
                  ->whereColumn('dt.id_ciudadano', 'gup_ciudadanos.id');
            }]);

        // Filtro por Junta Específica
        if (!empty($filtros['junta_id'])) {
            $junta = Junta::find($filtros['junta_id']);
            if ($junta) {
                $query->where(function($q) use ($junta) {
                    // Lógica para JAC (Barrio/Vereda)
                    if ($junta->id_barrio) $q->orWhere('id_barrio', $junta->id_barrio);
                    if ($junta->id_vereda) $q->orWhere('id_vereda', $junta->id_vereda);
                    
                    // Lógica para JAL (Comuna/Corregimiento)
                    if ($junta->id_comuna) $q->orWhere('id_comuna', $junta->id_comuna);
                    if ($junta->id_corregimiento) $q->orWhere('id_corregimiento', $junta->id_corregimiento);
                });
            }
        }

        // Filtro por Tipo de Junta (Todas las JAC o Todas las JAL)
        if (!empty($filtros['tipo_junta_id'])) {
            $tipoId = $filtros['tipo_junta_id'];
            
            // Obtener IDs de ubicaciones cubiertas por juntas de este tipo
            // Esto es una aproximación. Lo ideal sería tener la relación directa.
            // Pero dado el modelo, buscamos ciudadanos en territorios donde existen juntas de este tipo.
            
            $query->where(function($q) use ($tipoId) {
                if ($tipoId == 2) { // JAC
                    $q->whereIn('id_barrio', Junta::where('id_tipo_junta', 2)->whereNotNull('id_barrio')->pluck('id_barrio'))
                      ->orWhereIn('id_vereda', Junta::where('id_tipo_junta', 2)->whereNotNull('id_vereda')->pluck('id_vereda'));
                } elseif ($tipoId == 1) { // JAL
                    $q->whereIn('id_comuna', Junta::where('id_tipo_junta', 1)->whereNotNull('id_comuna')->pluck('id_comuna'))
                      ->orWhereIn('id_corregimiento', Junta::where('id_tipo_junta', 1)->whereNotNull('id_corregimiento')->pluck('id_corregimiento'));
                }
            });
        }

        // Filtros de Búsqueda
        if (!empty($filtros['busqueda'])) {
            $busqueda = $filtros['busqueda'];
            $query->where(function($q) use ($busqueda) {
                $q->where('numero_identificacion', 'like', "%{$busqueda}%")
                  ->orWhere('1er_nombre', 'like', "%{$busqueda}%")
                  ->orWhere('1er_apellido', 'like', "%{$busqueda}%");
            });
        }

        // Ordenamiento por riesgo (mayor puntaje = mayor riesgo/privación)
        $query->orderByDesc('indicador_privacion');

        return $query->paginate($perPage);
    }

    /**
     * Calcular nivel de riesgo basado en el puntaje
     */
    public function calcularNivelRiesgo($puntaje)
    {
        if ($puntaje <= 10) return ['nivel' => 'Bajo', 'color' => 'success', 'label' => 'Bienestar Alto'];
        if ($puntaje <= 30) return ['nivel' => 'Medio', 'color' => 'warning', 'label' => 'Riesgo Moderado'];
        return ['nivel' => 'Alto', 'color' => 'danger', 'label' => 'Riesgo Alto'];
    }

    /**
     * Obtener detalle completo de indicadores para un ciudadano
     */
    public function obtenerDetalleCiudadano($id)
    {
        $ciudadano = Ciudadano::with(['datosCiudadanos.tipoDato', 'datosCiudadanos.opcionSeleccionada', 'datosCiudadanos.categoria'])->findOrFail($id);
        
        $indicadores = $ciudadano->datosCiudadanos->map(function($dato) {
            return [
                'categoria' => $dato->categoria->name ?? 'General',
                'indicador' => $dato->tipoDato->name,
                'valor' => $dato->opcionSeleccionada->name_opcion,
                'puntaje' => $dato->opcionSeleccionada->ponderacion,
                'fecha' => $dato->created_at->format('Y-m-d')
            ];
        });

        $puntajeTotal = $indicadores->sum('puntaje');
        $riesgo = $this->calcularNivelRiesgo($puntajeTotal);

        return [
            'ciudadano' => $ciudadano,
            'indicadores' => $indicadores,
            'puntaje_total' => $puntajeTotal,
            'riesgo' => $riesgo
        ];
    }
}
