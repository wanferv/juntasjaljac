<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Oferta;
use App\Models\UbicacionOferta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UbicacionOfertaController extends Controller
{
    /**
     * Guardar ubicación (punto o área) para una oferta
     * 
     * POST /api/v1/ofertas/{oferta}/ubicacion
     */
    public function store(Request $request, Oferta $oferta)
    {
        $validator = Validator::make($request->all(), [
            'tipo' => 'required|in:punto,area',
            
            // Para puntos
            'punto.latitud' => 'required_if:tipo,punto|numeric|between:-90,90',
            'punto.longitud' => 'required_if:tipo,punto|numeric|between:-180,180',
            
            // Para áreas
            'area.tipo' => 'required_if:tipo,area|in:circulo,poligono,rectangulo',
            'area.radio' => 'nullable|integer|min:1',
            'area.vertices' => 'nullable|integer|min:3',
            'area.area' => 'nullable|string',
            'area.geoJSON' => 'required_if:tipo,area|array',
            
            // Opcionales
            'nombre' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Eliminar ubicación anterior si existe
            UbicacionOferta::where('id_oferta', $oferta->id)->delete();

            $ubicacion = new UbicacionOferta();
            $ubicacion->id_oferta = $oferta->id;

            if ($request->tipo === 'punto') {
                // Guardar punto
                $ubicacion->tipo_ubicacion = 'punto';
                $ubicacion->latitud = $request->input('punto.latitud');
                $ubicacion->longitud = $request->input('punto.longitud');
                $ubicacion->nombre = $request->nombre ?? 'Punto de ubicación';
                $ubicacion->descripcion = $request->descripcion;

                // Guardar en BD
                $ubicacion->save();

                // Actualizar columna GEOMETRY con el punto
                DB::statement(
                    "UPDATE gup_o_ubicaciones_oferta 
                     SET geometry = ST_GeomFromText(?) 
                     WHERE id = ?",
                    [
                        "POINT({$ubicacion->longitud} {$ubicacion->latitud})",
                        $ubicacion->id
                    ]
                );

            } else {
                // Guardar área
                $areaData = $request->input('area');
                
                $ubicacion->tipo_ubicacion = 'area';
                $ubicacion->tipo_area = $areaData['tipo'];
                $ubicacion->nombre = $request->nombre ?? "Área {$areaData['tipo']}";
                $ubicacion->descripcion = $request->descripcion;

                // Metadatos según tipo
                if ($areaData['tipo'] === 'circulo') {
                    $ubicacion->radio_metros = $areaData['radio'] ?? null;
                } elseif (in_array($areaData['tipo'], ['poligono', 'rectangulo'])) {
                    $ubicacion->num_vertices = $areaData['vertices'] ?? null;
                }

                // Área aproximada (viene del frontend formateada)
                if (isset($areaData['area'])) {
                    // Extraer números de strings como "1234.56 m²" o "12.34 hectáreas"
                    preg_match('/[\d.]+/', $areaData['area'], $matches);
                    $areaValue = floatval($matches[0] ?? 0);
                    
                    // Convertir a m² si está en hectáreas o km²
                    if (str_contains($areaData['area'], 'hectárea')) {
                        $areaValue *= 10000;
                    } elseif (str_contains($areaData['area'], 'km²')) {
                        $areaValue *= 1000000;
                    }
                    
                    $ubicacion->area_m2 = $areaValue;
                }

                // Guardar registro base
                $ubicacion->save();

                // Convertir GeoJSON a WKT y guardar geometría
                $geoJSON = $areaData['geoJSON'];
                $wkt = $this->convertGeoJsonToWKT($geoJSON);

                DB::statement(
                    "UPDATE gup_o_ubicaciones_oferta 
                     SET geometry = ST_GeomFromText(?),
                         geojson = ? 
                     WHERE id = ?",
                    [$wkt, json_encode($geoJSON), $ubicacion->id]
                );

                // Calcular y guardar centro del área
                $centroResult = DB::selectOne(
                    "SELECT ST_X(ST_Centroid(geometry)) as lng, 
                            ST_Y(ST_Centroid(geometry)) as lat 
                     FROM gup_o_ubicaciones_oferta WHERE id = ?",
                    [$ubicacion->id]
                );

                if ($centroResult) {
                    $ubicacion->centro_lat = $centroResult->lat;
                    $ubicacion->centro_lng = $centroResult->lng;
                    $ubicacion->save();
                }
            }

            DB::commit();

            // Recargar con relaciones
            $ubicacion->load('oferta');

            return response()->json([
                'success' => true,
                'message' => 'Ubicación guardada exitosamente',
                'data' => [
                    'id' => $ubicacion->id,
                    'tipo' => $ubicacion->tipo_ubicacion,
                    'tipo_area' => $ubicacion->tipo_area,
                    'latitud' => $ubicacion->latitud,
                    'longitud' => $ubicacion->longitud,
                    'centro_lat' => $ubicacion->centro_lat,
                    'centro_lng' => $ubicacion->centro_lng,
                    'radio_metros' => $ubicacion->radio_metros,
                    'area_m2' => $ubicacion->area_m2,
                    'nombre' => $ubicacion->nombre,
                    'oferta' => [
                        'id' => $oferta->id,
                        'nombre' => $oferta->nombre_servicio
                    ]
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar ubicación',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Convertir GeoJSON a WKT (Well-Known Text) para MySQL
     */
    private function convertGeoJsonToWKT(array $geoJSON): string
    {
        $geometry = $geoJSON['geometry'] ?? $geoJSON;
        $type = $geometry['type'];
        $coordinates = $geometry['coordinates'];

        switch ($type) {
            case 'Point':
                return sprintf('POINT(%s %s)', $coordinates[0], $coordinates[1]);

            case 'Polygon':
                $rings = [];
                foreach ($coordinates as $ring) {
                    $points = array_map(function($coord) {
                        return "{$coord[0]} {$coord[1]}";
                    }, $ring);
                    $rings[] = '(' . implode(', ', $points) . ')';
                }
                return 'POLYGON(' . implode(', ', $rings) . ')';

            case 'LineString':
                $points = array_map(function($coord) {
                    return "{$coord[0]} {$coord[1]}";
                }, $coordinates);
                return 'LINESTRING(' . implode(', ', $points) . ')';

            default:
                throw new \Exception("Tipo de geometría no soportado: {$type}");
        }
    }

    /**
     * Obtener ubicación de una oferta
     * 
     * GET /api/v1/ofertas/{oferta}/ubicacion
     */
    public function show(Oferta $oferta)
    {
        $ubicacion = UbicacionOferta::where('id_oferta', $oferta->id)->first();

        if (!$ubicacion) {
            return response()->json([
                'success' => false,
                'message' => 'Esta oferta no tiene ubicación asignada'
            ], 404);
        }

        // Obtener GeoJSON de la geometría
        $geoJSONResult = DB::selectOne(
            "SELECT ST_AsGeoJSON(geometry) as geojson 
             FROM gup_o_ubicaciones_oferta WHERE id = ?",
            [$ubicacion->id]
        );

        $data = [
            'id' => $ubicacion->id,
            'tipo' => $ubicacion->tipo_ubicacion,
            'tipo_area' => $ubicacion->tipo_area,
            'nombre' => $ubicacion->nombre,
            'descripcion' => $ubicacion->descripcion,
        ];

        if ($ubicacion->tipo_ubicacion === 'punto') {
            $data['punto'] = [
                'latitud' => (float) $ubicacion->latitud,
                'longitud' => (float) $ubicacion->longitud,
            ];
        } else {
            $data['area'] = [
                'tipo' => $ubicacion->tipo_area,
                'radio_metros' => $ubicacion->radio_metros,
                'area_m2' => (float) $ubicacion->area_m2,
                'num_vertices' => $ubicacion->num_vertices,
                'centro' => [
                    'latitud' => (float) $ubicacion->centro_lat,
                    'longitud' => (float) $ubicacion->centro_lng,
                ],
            ];
        }

        $data['geoJSON'] = json_decode($geoJSONResult->geojson ?? '{}', true);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Verificar si un punto está dentro del área de una oferta
     * 
     * POST /api/v1/ofertas/{oferta}/ubicacion/contiene-punto
     */
    public function contienePunto(Request $request, Oferta $oferta)
    {
        $validator = Validator::make($request->all(), [
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $ubicacion = UbicacionOferta::where('id_oferta', $oferta->id)->first();

        if (!$ubicacion) {
            return response()->json([
                'success' => false,
                'message' => 'Esta oferta no tiene ubicación asignada'
            ], 404);
        }

        $lat = $request->latitud;
        $lng = $request->longitud;

        $result = DB::selectOne(
            "SELECT ST_Contains(geometry, ST_GeomFromText(?)) as contiene 
             FROM gup_o_ubicaciones_oferta WHERE id = ?",
            ["POINT({$lng} {$lat})", $ubicacion->id]
        );

        $contiene = (bool) ($result->contiene ?? false);

        // Calcular distancia si no está contenido
        $distancia = null;
        if (!$contiene) {
            $distanciaResult = DB::selectOne(
                "SELECT ST_Distance_Sphere(geometry, ST_GeomFromText(?)) as distancia 
                 FROM gup_o_ubicaciones_oferta WHERE id = ?",
                ["POINT({$lng} {$lat})", $ubicacion->id]
            );
            $distancia = round($distanciaResult->distancia ?? 0);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'contiene' => $contiene,
                'distancia_metros' => $distancia,
                'mensaje' => $contiene 
                    ? 'El punto está dentro del área de la oferta'
                    : "El punto está a {$distancia} metros del área"
            ]
        ]);
    }

    /**
     * Eliminar ubicación de una oferta
     * 
     * DELETE /api/v1/ofertas/{oferta}/ubicacion
     */
    public function destroy(Oferta $oferta)
    {
        $ubicacion = UbicacionOferta::where('id_oferta', $oferta->id)->first();

        if (!$ubicacion) {
            return response()->json([
                'success' => false,
                'message' => 'Esta oferta no tiene ubicación asignada'
            ], 404);
        }

        $ubicacion->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ubicación eliminada exitosamente'
        ]);
    }
}
