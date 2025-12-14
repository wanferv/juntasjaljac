<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CatalogosController extends Controller
{
    /**
     * Obtener todos los catálogos en una sola llamada
     * 
     * @return JsonResponse
     */
    public function obtenerTodos(): JsonResponse
    {
        try {
            $catalogos = [
                'tipos_identificacion' => $this->obtenerCatalogo('gen_tipos_identificacion', ['id', 'nombre']),
                'generos' => $this->obtenerCatalogo('gen_generos', ['id', 'nombre']),
                'paises' => $this->obtenerCatalogo('gen_paises', ['id', 'nombre']),
                'departamentos' => $this->obtenerDepartamentos(),
                'ciudades' => $this->obtenerCiudades(),
                'barrios' => $this->obtenerBarrios(),
                'estado_civil' => $this->obtenerCatalogo('gen_estados_civiles', ['id', 'nombre']),
                'grupos_etnicos' => $this->obtenerCatalogo('gen_etnias', ['id', 'nombre']),
                'discapacidades' => $this->obtenerCatalogo('gen_discapacidades', ['id', 'name']),
                'niveles_educativos' => $this->obtenerCatalogo('gen_niveles_educativos', ['id', 'name']),
                'ocupaciones' => $this->obtenerCatalogo('gen_ocupaciones', ['id', 'nombre']),
                'comunas' => $this->obtenerCatalogo('gen_comunas', ['id', 'nombre']),
                'corregimientos' => $this->obtenerCatalogo('gen_corregimientos', ['id', 'nombre','id_ciudad']),
                'veredas' => $this->obtenerCatalogo('gen_veredas', ['id', 'nombre', 'id_corregimiento']),
                'zonas' => $this->obtenerCatalogo('gen_zonas', ['id', 'nombre']),
                'regimen_salud' => $this->obtenerCatalogo('gen_regimen_salud', ['id', 'name']),
                'niveles_ingresos' => $this->obtenerCatalogo('gen_nivel_ingresos', ['id', 'name']),
                'situaciones_laborales' => $this->obtenerCatalogo('gen_situacion_laboral', ['id', 'name']),
                'tipos_comunidades' => $this->obtenerCatalogo('gup_c_tipos_comunidades', ['id', 'name', 'descripcion']),
                'pensiones' => $this->obtenerCatalogo('gen_pension', ['id', 'name']),
                'estados_ciudadano' => $this->obtenerCatalogo('gen_estados_ciudadanos', ['id', 'name', 'descripcion'])
            ];

            \Log::info("Catálogos obtenidos: " . json_encode($catalogos));

            return response()->json([   
                'success' => true,
                'message' => 'Catálogos obtenidos correctamente',
                'data' => $catalogos
            ]);

        } catch (\Exception $e) {
            \Log::error('Error al obtener catálogos unificados: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los catálogos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Método genérico para obtener catálogos
     */
    private function obtenerCatalogo(string $tabla, array $campos = ['id', 'nombre'])
    {
        try {
            // Verificar si la tabla existe
            if (!$this->tablaExiste($tabla)) {
                \Log::warning("Tabla '$tabla' no existe");
                return [];
            }

            \Log::info("Obteniendo catálogo '$tabla' con campos: " . implode(', ', $campos));

            $query = DB::table($tabla)->select($campos);
            
            // Agregar condición de estado si la columna existe
            if ($this->columnaExiste($tabla, 'estado')) {
                $query->where('estado', true);
                \Log::info("Aplicando filtro de estado=true para tabla '$tabla'");
            }
            
            $result = $query->orderBy('id')->get()->toArray();
            \Log::info("Tabla '$tabla' devolvió " . count($result) . " registros");
            
            return $result;

        } catch (\Exception $e) {
            \Log::warning("Error obteniendo catálogo '$tabla': " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener ciudades con manejo especial de nombres
     */
    private function obtenerCiudades()
    {
        try {
            if (!$this->tablaExiste('ciudades')) {
                return [];
            }

            $campos = ['id', 'departamento_id'];
            
            // Verificar qué campo de nombre existe
            if ($this->columnaExiste('ciudades', 'nombre')) {
                $campos[] = 'nombre';
            }
            if ($this->columnaExiste('ciudades', 'nombre_ciudad')) {
                $campos[] = 'nombre_ciudad';
            }

            $query = DB::table('ciudades')->select($campos);
            
            if ($this->columnaExiste('ciudades', 'estado')) {
                $query->where('estado', true);
            }

            return $query->orderBy('id')->get()->map(function ($ciudad) {
                return [
                    'id' => $ciudad->id,
                    'nombre' => $ciudad->nombre ?? $ciudad->nombre_ciudad ?? 'Sin nombre',
                    'departamento_id' => $ciudad->departamento_id ?? null
                ];
            })->toArray();

        } catch (\Exception $e) {
            \Log::warning('Error obteniendo ciudades: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener barrios con manejo especial de nombres
     */
    private function obtenerBarrios()
    {
        try {
            if (!$this->tablaExiste('barrios')) {
                return [];
            }

            $campos = ['id', 'ciudad_id'];
            
            // Verificar qué campo de nombre existe
            if ($this->columnaExiste('barrios', 'nombre')) {
                $campos[] = 'nombre';
            }
            if ($this->columnaExiste('barrios', 'descripcion')) {
                $campos[] = 'descripcion';
            }

            $query = DB::table('barrios')->select($campos);
            
            if ($this->columnaExiste('barrios', 'estado')) {
                $query->where('estado', true);
            }

            return $query->orderBy('id')->get()->map(function ($barrio) {
                return [
                    'id' => $barrio->id,
                    'nombre' => $barrio->nombre ?? $barrio->descripcion ?? 'Sin nombre',
                    'ciudad_id' => $barrio->ciudad_id ?? null
                ];
            })->toArray();

        } catch (\Exception $e) {
            \Log::warning('Error obteniendo barrios: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener departamentos con manejo especial de nombres de columnas
     */
    private function obtenerDepartamentos()
    {
        try {
            if (!$this->tablaExiste('gen_departamentos')) {
                return [];
            }

            // Los nombres reales de las columnas según el error SQL
            $query = DB::table('gen_departamentos')
                ->select('id as id', 'nombre as nombre', 'id_pais')
                ->orderBy('nombre');
            
            if ($this->columnaExiste('gen_departamentos', 'estado')) {
                $query->where('estado', true);
            }

            return $query->get()->toArray();

        } catch (\Exception $e) {
            \Log::warning('Error obteniendo departamentos: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Verificar si una tabla existe
     */
    private function tablaExiste(string $tabla): bool
    {
        try {
            return DB::getSchemaBuilder()->hasTable($tabla);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Verificar si una columna existe en una tabla
     */
    private function columnaExiste(string $tabla, string $columna): bool
    {
        try {
            return DB::getSchemaBuilder()->hasColumn($tabla, $columna);
        } catch (\Exception $e) {
            return false;
        }
    }
}