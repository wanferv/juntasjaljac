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
            
            // Para puntos - OPCIONAL si hay ubicación administrativa
            'punto.latitud' => 'nullable|numeric|between:-90,90',
            'punto.longitud' => 'nullable|numeric|between:-180,180',
            
            // Para áreas
            'area.tipo' => 'required_if:tipo,area|in:circulo,poligono,rectangulo',
            'area.radio' => 'nullable|integer|min:1',
            'area.vertices' => 'nullable|integer|min:3',
            'area.area' => 'nullable|string',
            'area.geoJSON' => 'required_if:tipo,area|array',
            
            // Ubicación administrativa - al menos uno debe existir
            'id_departamento' => 'nullable|integer|exists:gen_departamentos,id',
            'id_cidudad' => 'nullable|integer|exists:gen_ciudades,id_ciudad',
            'id_zona' => 'nullable|integer|exists:gen_zonas,id',
            'id_comuna' => 'nullable|integer|exists:gen_comunas,id',
            'id_corregimiento' => 'nullable|integer|exists:gen_corregimientos,id',
            'id_veredad' => 'nullable|integer|exists:gen_veredas,id',
            'id_barrio' => 'nullable|integer|exists:gen_barrios,id',
            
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
        
        // Validación adicional: Debe tener al menos ubicación admin O coordenadas
        $tieneAdmin = $request->filled('id_departamento') || $request->filled('id_cidudad');
        $tienePunto = $request->filled('punto.latitud') && $request->filled('punto.longitud');
        $tieneArea = $request->tipo === 'area' && $request->filled('area.geoJSON');
        
        if (!$tieneAdmin && !$tienePunto && !$tieneArea) {
            return response()->json([
                'success' => false,
                'message' => 'Debe proporcionar al menos ubicación administrativa (departamento/ciudad) o coordenadas geográficas',
                'errors' => [
                    'ubicacion' => ['Debe proporcionar al menos departamento, ciudad, punto o área']
                ]
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Eliminar ubicación anterior si existe
            UbicacionOferta::where('id_oferta', $oferta->id)->delete();

            if ($request->tipo === 'punto' && $tienePunto) {
                // Guardar punto CON coordenadas usando INSERT directo
                $ubicacionId = DB::table('gup_o_ubicaciones_oferta')->insertGetId([
                    'id_oferta' => $oferta->id,
                    'tipo_ubicacion' => 'punto',
                    'latitud' => $request->input('punto.latitud'),
                    'longitud' => $request->input('punto.longitud'),
                    'nombre' => $request->nombre ?? 'Punto de ubicación',
                    'descripcion' => $request->descripcion,
                    // Ubicación administrativa
                    'id_departamento' => $request->id_departamento,
                    'id_cidudad' => $request->id_cidudad,
                    'id_zona' => $request->id_zona,
                    'id_comuna' => $request->id_comuna,
                    'id_corregimiento' => $request->id_corregimiento,
                    'id_veredad' => $request->id_veredad,
                    'id_barrio' => $request->id_barrio,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Actualizar columna GEOMETRY con el punto
                $lat = $request->input('punto.latitud');
                $lng = $request->input('punto.longitud');
                
                DB::statement(
                    "UPDATE gup_o_ubicaciones_oferta 
                     SET geometry = ST_GeomFromText(?) 
                     WHERE id = ?",
                    ["POINT({$lng} {$lat})", $ubicacionId]
                );

                // Recuperar el registro
                $ubicacion = UbicacionOferta::find($ubicacionId);

            } elseif ($request->tipo === 'punto' && !$tienePunto && $tieneAdmin) {
                // Guardar SOLO ubicación administrativa SIN coordenadas
                $ubicacionId = DB::table('gup_o_ubicaciones_oferta')->insertGetId([
                    'id_oferta' => $oferta->id,
                    'tipo_ubicacion' => 'punto',
                    'nombre' => $request->nombre ?? 'Ubicación administrativa',
                    'descripcion' => $request->descripcion,
                    // Ubicación administrativa
                    'id_departamento' => $request->id_departamento,
                    'id_cidudad' => $request->id_cidudad,
                    'id_zona' => $request->id_zona,
                    'id_comuna' => $request->id_comuna,
                    'id_corregimiento' => $request->id_corregimiento,
                    'id_veredad' => $request->id_veredad,
                    'id_barrio' => $request->id_barrio,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Recuperar el registro
                $ubicacion = UbicacionOferta::find($ubicacionId);

            } elseif ($tieneArea) {
                // Guardar área
                $areaData = $request->input('area');
                
                // Calcular área en m²
                $areaM2 = null;
                if (isset($areaData['area'])) {
                    preg_match('/[\d.]+/', $areaData['area'], $matches);
                    $areaValue = floatval($matches[0] ?? 0);
                    
                    if (str_contains($areaData['area'], 'hectárea')) {
                        $areaValue *= 10000;
                    } elseif (str_contains($areaData['area'], 'km²')) {
                        $areaValue *= 1000000;
                    }
                    
                    $areaM2 = $areaValue;
                }

                // Insertar registro base
                $ubicacionId = DB::table('gup_o_ubicaciones_oferta')->insertGetId([
                    'id_oferta' => $oferta->id,
                    'tipo_ubicacion' => 'area',
                    'tipo_area' => $areaData['tipo'],
                    'nombre' => $request->nombre ?? "Área {$areaData['tipo']}",
                    'descripcion' => $request->descripcion,
                    'radio_metros' => $areaData['tipo'] === 'circulo' ? ($areaData['radio'] ?? null) : null,
                    'num_vertices' => in_array($areaData['tipo'], ['poligono', 'rectangulo']) ? ($areaData['vertices'] ?? null) : null,
                    'area_m2' => $areaM2,
                    // Ubicación administrativa
                    'id_departamento' => $request->id_departamento,
                    'id_cidudad' => $request->id_cidudad,
                    'id_zona' => $request->id_zona,
                    'id_comuna' => $request->id_comuna,
                    'id_corregimiento' => $request->id_corregimiento,
                    'id_veredad' => $request->id_veredad,
                    'id_barrio' => $request->id_barrio,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Convertir GeoJSON a WKT y guardar geometría
                $geoJSON = $areaData['geoJSON'];
                $wkt = $this->convertGeoJsonToWKT($geoJSON);

                DB::statement(
                    "UPDATE gup_o_ubicaciones_oferta 
                     SET geometry = ST_GeomFromText(?),
                         geojson = ? 
                     WHERE id = ?",
                    [$wkt, json_encode($geoJSON), $ubicacionId]
                );

                // Calcular y guardar centro del área
                $centroResult = DB::selectOne(
                    "SELECT ST_X(ST_Centroid(geometry)) as lng, 
                            ST_Y(ST_Centroid(geometry)) as lat 
                     FROM gup_o_ubicaciones_oferta WHERE id = ?",
                    [$ubicacionId]
                );

                if ($centroResult) {
                    DB::table('gup_o_ubicaciones_oferta')
                        ->where('id', $ubicacionId)
                        ->update([
                            'centro_lat' => $centroResult->lat,
                            'centro_lng' => $centroResult->lng,
                        ]);
                }

                // Recuperar el registro
                $ubicacion = UbicacionOferta::find($ubicacionId);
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
