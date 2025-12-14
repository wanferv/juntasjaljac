<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\TipoIdentificacion;
use App\Models\Genero;
use App\Models\Pais;
use App\Models\Departamento;
use App\Models\Ciudad;
use App\Models\Barrio;
use App\Models\EstadoCivil;
use App\Models\GrupoEtnico;
use App\Models\Discapacidad;
use App\Models\NivelEducativo;
use App\Models\Ocupacion;
use App\Models\Comuna;
use App\Models\Corregimiento;
use App\Models\Vereda;
use App\Models\Zona;
use App\Models\RegimenSalud;
use App\Models\NivelIngreso;
use App\Models\SituacionLaboral;
use App\Models\TipoComunidad;
use App\Models\Pension;
use App\Models\EstadoCiudadano;
use App\Models\TipoMiembro;
use App\Models\TipoPostulante;

class CatalogoController extends Controller
{
    protected function ok($data): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $data]);
    }

    /**
     * Endpoint unificado de catálogos para ofertas
     * Devuelve todos los catálogos necesarios en una sola petición
     * Optimizado para carga rápida con cache y queries eficientes
     */
    public function catalogosOfertas(): JsonResponse
    {
        try {
            // Usar cache de 1 hora para catálogos que no cambian frecuentemente
            $catalogos = cache()->remember('catalogos_ofertas_v1', 3600, function () {
                // Cargar categorías de requerimientos con el formato correcto
                $categorias = \App\Models\CategoriaRequerimiento::select('id', 'name')
                    ->orderBy('name')
                    ->get()
                    ->map(function ($categoria) {
                        return [
                            'id' => $categoria->id,
                            'value' => $categoria->name,
                            'label' => $categoria->getNombreFormateadoAttribute(),
                            'name' => $categoria->name // Para tablas de gestión
                        ];
                    });

                return [
                    'departamentos' => Departamento::select('id', 'nombre', 'id_pais')
                        ->orderBy('nombre')
                        ->get(),

                    'zonas' => Zona::select('id', 'nombre')
                        ->orderBy('nombre')
                        ->get(),

                    'comunas' => Comuna::select('id', 'nombre')
                        ->orderBy('id', 'asc')
                        ->get(),

                    'categorias_requerimientos' => $categorias,

                    // Tipos de requerimientos (activos)
                    'tipos_requerimientos' => \App\Models\TipoRequerimiento::activo()
                        ->select('id', 'name', 'categoria_id')
                        ->orderBy('name')
                        ->get(),

                    // Tipos de entidades ofertantes (simple listado)
                    'tipos_entidades_ofertantes' => \Illuminate\Support\Facades\DB::table('gup_o_tipos_entidades_ofertantes')
                        ->select('id', 'tipo as name')
                        ->orderBy('tipo')
                        ->get(),

                    // Categorías de ofertas
                    'categorias_ofertas' => \App\Models\CategoriaOferta::select('id', 'name', 'descripcion')
                        ->orderBy('name')
                        ->get(),

                    // Población objetivo
                    'poblacion_objetivo' => \App\Models\PoblacionObjetivo::select('id', 'name')
                        ->orderBy('name')
                        ->get(),

                    'estados_oferta' => \App\Models\EstadoOferta::select('id', 'name', 'descripcion')
                        ->orderBy('id')
                        ->get(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $catalogos,
                'cached' => true,
                'timestamp' => now()->toIso8601String()
            ]);

        } catch (\Exception $e) {
            \Log::error('Error cargando catálogos ofertas: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar catálogos',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function tiposIdentificacion(): JsonResponse
    {
        return $this->ok(TipoIdentificacion::select('id','nombre')->orderBy('nombre')->get());
    }

    public function generos(): JsonResponse
    {
        return $this->ok(Genero::select('id','nombre')->orderBy('nombre')->get());
    }

    public function paises(): JsonResponse
    {
        return $this->ok(Pais::select('id','nombre')->orderBy('nombre')->get());
    }

    public function departamentos(Request $request): JsonResponse
    {
        $paisId = $request->get('pais_id');
        $query = Departamento::select('id as id','nombre as nombre','id_pais')->orderBy('nombre');
        if ($paisId) { $query->where('id_pais', $paisId); }
        return $this->ok($query->get());
    }

    public function ciudades(Request $request): JsonResponse
    {
        $departamentoId = $request->get('departamento_id');
        
        $query = Ciudad::orderBy('nombre_ciudad');
        
        if ($departamentoId) {
            $query->where('id_departamento', $departamentoId);
        }
        
        $ciudades = $query->get()->map(function($ciudad) {
            return [
                'id' => $ciudad->id_ciudad,
                'nombre' => $ciudad->nombre_ciudad,
                'id_departamento' => $ciudad->id_departamento,
                'id_ciudad' => $ciudad->id_ciudad,
                'nombre_ciudad' => $ciudad->nombre_ciudad
            ];
        });
        
        return $this->ok($ciudades);
    }

    public function barrios(Request $request): JsonResponse
    {
        $ciudadId = $request->get('ciudad_id');
        $comunaId = $request->get('comuna_id');
        $query = Barrio::select('id as id_barrio','nombre as nombre_barrio','id_ciudad','comuna_id')->orderBy('nombre');
        if ($ciudadId) { $query->where('id_ciudad', $ciudadId); }
        if ($comunaId) { $query->where('comuna_id', $comunaId); }
        return $this->ok($query->get());
    }

    public function estadoCivil(): JsonResponse
    {
        return $this->ok(EstadoCivil::select('id','estado_civil as nombre')->orderBy('estado_civil')->get());
    }

    public function gruposEtnicos(): JsonResponse
    {
        return $this->ok(GrupoEtnico::select('id','name as nombre')->orderBy('name')->get());
    }

    public function discapacidades(): JsonResponse
    {
        // Ajustar si se confirma estructura real
        return $this->ok(Discapacidad::select('id','name as nombre')->orderBy('name')->get());
    }

    public function nivelesEducativos(): JsonResponse
    {
        return $this->ok(NivelEducativo::select('id','name as nombre')->orderBy('name')->get());
    }

    public function ocupaciones(): JsonResponse
    {
        return $this->ok(Ocupacion::select('id','nombre')->orderBy('nombre')->get());
    }

    public function comunas(): JsonResponse
    {
        return $this->ok(Comuna::select('id as id_comuna','nombre as nombre_comuna')->orderBy('id','asc')->get());
    }

    public function corregimientos(Request $request): JsonResponse
    {
        $ciudadId = $request->get('ciudad_id');
        $q = Corregimiento::select('id as id_corregimiento','nombre as nombre_corregimiento','id_ciudad');
        if ($ciudadId) { $q->where('id_ciudad',$ciudadId); }
        return $this->ok($q->orderBy('nombre')->get());
    }

    public function veredas(Request $request): JsonResponse
    {
        $corregimientoId = $request->get('corregimiento_id');
        $q = Vereda::select('id as id_vereda','nombre as nombre_vereda','id_corregimiento');
        if ($corregimientoId) { $q->where('id_corregimiento',$corregimientoId); }
        return $this->ok($q->orderBy('nombre')->get());
    }

    public function zonas(): JsonResponse
    {
        return $this->ok(Zona::select('id as id_zona','nombre as nombre_zona')->orderBy('nombre')->get());
    }

    public function regimenSalud(): JsonResponse
    {
        return $this->ok(RegimenSalud::select('id','name as nombre')->orderBy('name')->get());
    }

    public function nivelesIngresos(): JsonResponse
    {
        return $this->ok(NivelIngreso::select('id','name as nombre')->orderBy('name')->get());
    }

    public function situacionesLaborales(): JsonResponse
    {
        return $this->ok(SituacionLaboral::select('id','name as nombre')->orderBy('name')->get());
    }

    public function tiposComunidades(): JsonResponse
    {
        return $this->ok(TipoComunidad::select('id','name as nombre')->orderBy('name')->get());
    }

    public function pensiones(): JsonResponse
    {
        return $this->ok(Pension::select('id','name as nombre')->orderBy('name')->get());
    }

    public function estadosCiudadano(): JsonResponse
    {
        return $this->ok(EstadoCiudadano::select('id','name as nombre')->orderBy('id')->get());
    }

    public function tiposMiembros(): JsonResponse
    {
        return $this->ok(TipoMiembro::select('id','name')->orderBy('name')->get());
    }

    public function tiposPostulante(): JsonResponse
    {
        return $this->ok(TipoPostulante::select('id','name')->orderBy('id')->get());
    }

    public function ciudadesPorDepartamento($departamentoId): JsonResponse
    {
        $ciudades = Ciudad::where('id_departamento', $departamentoId)
            ->orderBy('nombre_ciudad')
            ->get()
            ->map(function($ciudad) {
                return [
                    'id' => $ciudad->id_ciudad,
                    'nombre' => $ciudad->nombre_ciudad,
                    'id_departamento' => $ciudad->id_departamento,
                    'id_ciudad' => $ciudad->id_ciudad,
                    'nombre_ciudad' => $ciudad->nombre_ciudad
                ];
            });

        return $this->ok($ciudades);
    }

    public function zonasPorCiudad($ciudadId): JsonResponse
    {
        // Si las zonas no están relacionadas directamente con ciudades,
        // devolver todas las zonas disponibles
        return $this->ok(
            Zona::select('id as id_zona', 'nombre as nombre_zona')
                ->orderBy('nombre')
                ->get()
        );
    }

    public function poblacionObjetivo(): JsonResponse
    {
        return $this->ok(
            \App\Models\PoblacionObjetivo::select('id', 'name', 'descripcion')
                ->orderBy('name')
                ->get()
        );
    }

    /**
     * Obtener GeoJSON de comunas de Cali (datos estáticos)
     */
    public function getComunasGeoJSON(): JsonResponse
    {
        try {
            // Intentar leer el archivo GeoJSON
            $geojsonPath = storage_path('app/geojson/comunas_cali.json');
            
            if (file_exists($geojsonPath)) {
                $geojson = json_decode(file_get_contents($geojsonPath), true);
                
                return response()->json([
                    'success' => true,
                    'data' => $geojson
                ]);
            }
            
            // Si no existe el archivo, retornar datos por defecto (cuadrícula aproximada)
            $comunasGeoJSON = $this->getComunasDefault();
            
            return response()->json([
                'success' => true,
                'data' => $comunasGeoJSON
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error cargando GeoJSON de comunas: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar datos geográficos de comunas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener datos por defecto de comunas (cuadrícula aproximada)
     */
    private function getComunasDefault(): array
    {
        return [
            'type' => 'FeatureCollection',
            'features' => [
                // Fila 1 (Norte)
                ['type' => 'Feature', 'properties' => ['id' => 1, 'nombre' => '1'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5447, 3.4516], [-76.5385, 3.4516], [-76.5385, 3.4573], [-76.5447, 3.4573], [-76.5447, 3.4516]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 2, 'nombre' => '2'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5385, 3.4516], [-76.5323, 3.4516], [-76.5323, 3.4573], [-76.5385, 3.4573], [-76.5385, 3.4516]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 3, 'nombre' => '3'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5323, 3.4516], [-76.5261, 3.4516], [-76.5261, 3.4573], [-76.5323, 3.4573], [-76.5323, 3.4516]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 4, 'nombre' => '4'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5261, 3.4516], [-76.5199, 3.4516], [-76.5199, 3.4573], [-76.5261, 3.4573], [-76.5261, 3.4516]]]]],
                
                // Fila 2
                ['type' => 'Feature', 'properties' => ['id' => 5, 'nombre' => '5'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5447, 3.4459], [-76.5385, 3.4459], [-76.5385, 3.4516], [-76.5447, 3.4516], [-76.5447, 3.4459]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 6, 'nombre' => '6'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5385, 3.4459], [-76.5323, 3.4459], [-76.5323, 3.4516], [-76.5385, 3.4516], [-76.5385, 3.4459]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 7, 'nombre' => '7'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5323, 3.4459], [-76.5261, 3.4459], [-76.5261, 3.4516], [-76.5323, 3.4516], [-76.5323, 3.4459]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 8, 'nombre' => '8'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5261, 3.4459], [-76.5199, 3.4459], [-76.5199, 3.4516], [-76.5261, 3.4516], [-76.5261, 3.4459]]]]],
                
                // Fila 3 (Centro)
                ['type' => 'Feature', 'properties' => ['id' => 9, 'nombre' => '9'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5447, 3.4402], [-76.5385, 3.4402], [-76.5385, 3.4459], [-76.5447, 3.4459], [-76.5447, 3.4402]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 10, 'nombre' => '10'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5385, 3.4402], [-76.5323, 3.4402], [-76.5323, 3.4459], [-76.5385, 3.4459], [-76.5385, 3.4402]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 11, 'nombre' => '11'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5323, 3.4402], [-76.5261, 3.4402], [-76.5261, 3.4459], [-76.5323, 3.4459], [-76.5323, 3.4402]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 12, 'nombre' => '12'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5261, 3.4402], [-76.5199, 3.4402], [-76.5199, 3.4459], [-76.5261, 3.4459], [-76.5261, 3.4402]]]]],
                
                // Fila 4
                ['type' => 'Feature', 'properties' => ['id' => 13, 'nombre' => '13'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5447, 3.4345], [-76.5385, 3.4345], [-76.5385, 3.4402], [-76.5447, 3.4402], [-76.5447, 3.4345]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 14, 'nombre' => '14'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5385, 3.4345], [-76.5323, 3.4345], [-76.5323, 3.4402], [-76.5385, 3.4402], [-76.5385, 3.4345]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 15, 'nombre' => '15'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5323, 3.4345], [-76.5261, 3.4345], [-76.5261, 3.4402], [-76.5323, 3.4402], [-76.5323, 3.4345]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 16, 'nombre' => '16'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5261, 3.4345], [-76.5199, 3.4345], [-76.5199, 3.4402], [-76.5261, 3.4402], [-76.5261, 3.4345]]]]],
                
                // Fila 5 (Sur)
                ['type' => 'Feature', 'properties' => ['id' => 17, 'nombre' => '17'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5447, 3.4288], [-76.5385, 3.4288], [-76.5385, 3.4345], [-76.5447, 3.4345], [-76.5447, 3.4288]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 18, 'nombre' => '18'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5385, 3.4288], [-76.5323, 3.4288], [-76.5323, 3.4345], [-76.5385, 3.4345], [-76.5385, 3.4288]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 19, 'nombre' => '19'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5323, 3.4288], [-76.5261, 3.4288], [-76.5261, 3.4345], [-76.5323, 3.4345], [-76.5323, 3.4288]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 20, 'nombre' => '20'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5261, 3.4288], [-76.5199, 3.4288], [-76.5199, 3.4345], [-76.5261, 3.4345], [-76.5261, 3.4288]]]]],
                
                // Fila 6 (extremo sur)
                ['type' => 'Feature', 'properties' => ['id' => 21, 'nombre' => '21'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5385, 3.4231], [-76.5323, 3.4231], [-76.5323, 3.4288], [-76.5385, 3.4288], [-76.5385, 3.4231]]]]],
                ['type' => 'Feature', 'properties' => ['id' => 22, 'nombre' => '22'], 'geometry' => ['type' => 'Polygon', 'coordinates' => [[[-76.5323, 3.4231], [-76.5261, 3.4231], [-76.5261, 3.4288], [-76.5323, 3.4288], [-76.5323, 3.4231]]]]]
            ]
        ];
    }
}
