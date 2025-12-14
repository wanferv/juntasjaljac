<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

/**
 * Resource para serializar ubicaciones de ofertas
 * 
 * Proporciona formato consistente para respuestas API
 * Arquitectura SOA - Capa de Presentación
 */
class UbicacionOfertaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $data = [
            'id' => $this->id,
            'oferta_id' => $this->id_oferta,
            'tipo_ubicacion' => $this->tipo_ubicacion,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];

        // Datos específicos según el tipo
        if ($this->esPunto()) {
            $data['punto'] = [
                'latitud' => (float) $this->latitud,
                'longitud' => (float) $this->longitud,
            ];
        } else {
            $data['area'] = [
                'tipo' => $this->tipo_area,
                'radio_metros' => $this->radio_metros,
                'area_m2' => (float) $this->area_m2,
                'area_formateada' => $this->getAreaFormateada(),
                'num_vertices' => $this->num_vertices,
                'centro' => [
                    'latitud' => (float) $this->centro_lat,
                    'longitud' => (float) $this->centro_lng,
                ],
            ];
        }

        // Incluir GeoJSON si está disponible
        if ($this->resource->geometry) {
            $geoJSONResult = DB::selectOne(
                "SELECT ST_AsGeoJSON(geometry) as geojson 
                 FROM gup_o_ubicaciones_oferta WHERE id = ?",
                [$this->id]
            );
            
            $data['geoJSON'] = json_decode($geoJSONResult->geojson ?? '{}', true);
        }

        // Incluir oferta si está cargada
        if ($this->relationLoaded('oferta')) {
            $data['oferta'] = [
                'id' => $this->oferta->id,
                'nombre' => $this->oferta->nombre_servicio,
                'descripcion' => $this->oferta->descripcion,
            ];
        }

        // Incluir datos de división territorial si están cargados
        if ($this->id_departamento || $this->id_cidudad || $this->id_zona) {
            $data['division_territorial'] = [
                'departamento_id' => $this->id_departamento,
                'ciudad_id' => $this->id_cidudad,
                'zona_id' => $this->id_zona,
                'comuna_id' => $this->id_comuna,
                'barrio_id' => $this->id_barrio,
                'direccion' => $this->direccion,
            ];

            // Nombres de las entidades si están cargadas
            if ($this->relationLoaded('ciudad')) {
                $data['division_territorial']['ciudad'] = $this->ciudad?->nombre;
            }
            if ($this->relationLoaded('barrio')) {
                $data['division_territorial']['barrio'] = $this->barrio?->nombre;
            }
        }

        return $data;
    }

    /**
     * Resource adicional para respuestas con metadata
     */
    public function with($request)
    {
        return [
            'meta' => [
                'version' => 'v1',
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }
}
