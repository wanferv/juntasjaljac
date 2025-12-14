<?php

namespace App\Services;

use App\Models\Ciudadano;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CiudadanoService
{
    /**
     * Obtener todos los ciudadanos con paginación
     *
     * @param int $perPage
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAllPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Ciudadano::query()->with([
            'tipoIdentificacion','genero','paisResidencia','departamento','ciudad','barrio',
            'zona','comuna','corregimiento','vereda','estadoCivil','grupoEtnico','discapacidad',
            'nivelEducativo','ocupacion','regimenSalud','nivelIngresos','situacionLaboral','comunidadAsociacion','pension','estadoCiudadano',
            'datosCiudadanos' // Agregar eager loading de datos ciudadanos
        ]);

        // Aplicar búsqueda general
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('1er_nombre', 'LIKE', "%{$search}%")
                  ->orWhere('2do_nombre', 'LIKE', "%{$search}%")
                  ->orWhere('1er_apellido', 'LIKE', "%{$search}%")
                  ->orWhere('2do_apellido', 'LIKE', "%{$search}%")
                  ->orWhere('numero_identificacion', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Filtro por estado (usar id_estado_ciudadano en lugar de estado)
        if (isset($filters['estado']) && $filters['estado'] !== '') {
            // Convertir el filtro booleano a id_estado_ciudadano
            $estadoId = $filters['estado'] == true || $filters['estado'] == '1' ? 1 : 2;
            $query->where('id_estado_ciudadano', $estadoId);
        }

        // Filtro por tipo de identificación
        if (!empty($filters['tipo_identificacion_id'])) {
            $query->where('tipo_identificacion_id', $filters['tipo_identificacion_id']);
        }

        // Filtro por número de identificación
        if (!empty($filters['identificacion'])) {
            $query->where('numero_identificacion', 'LIKE', "%{$filters['identificacion']}%");
        }

        // Filtro por género
        if (!empty($filters['genero_id'])) {
            $query->where('genero_id', $filters['genero_id']);
        }

        // Filtro por estado civil
        if (!empty($filters['id_estado_civil'])) {
            $query->where('id_estado_civil', $filters['id_estado_civil']);
        }

        // Filtros de ubicación
        if (!empty($filters['pais_id'])) {
            $query->where('pais_residencia_id', $filters['pais_id']);
        }
        
        if (!empty($filters['departamento_id'])) {
            $query->where('id_departamento', $filters['departamento_id']);
        }
        
        if (!empty($filters['ciudad_id'])) {
            $query->where('id_ciudad_reside', $filters['ciudad_id']);
        }
        
        if (!empty($filters['barrio_id'])) {
            $query->where('id_barrio', $filters['barrio_id']);
        }

        if (!empty($filters['id_zona'])) {
            $query->where('id_zona', $filters['id_zona']);
        }

        if (!empty($filters['id_comuna'])) {
            $query->where('id_comuna', $filters['id_comuna']);
        }

        // Filtros socioeconómicos
        if (!empty($filters['id_grupo_etnico'])) {
            $query->where('id_grupo_etnico', $filters['id_grupo_etnico']);
        }

        if (!empty($filters['id_nivel_educativo'])) {
            $query->where('id_nivel_educativo', $filters['id_nivel_educativo']);
        }

        if (!empty($filters['id_situacion_laboral'])) {
            $query->where('id_situacion_laboral', $filters['id_situacion_laboral']);
        }

        if (!empty($filters['id_nivel_ingresos'])) {
            $query->where('id_nivel_ingresos', $filters['id_nivel_ingresos']);
        }

        if (!empty($filters['estrato'])) {
            $query->where('estrato', $filters['estrato']);
        }

        if (!empty($filters['discapacidad_id'])) {
            $query->where('discapacidad_id', $filters['discapacidad_id']);
        }

        if (!empty($filters['id_regimen_salud'])) {
            $query->where('id_regimen_salud', $filters['id_regimen_salud']);
        }

        if (!empty($filters['id_pension'])) {
            $query->where('id_pension', $filters['id_pension']);
        }

        return $query->orderBy('1er_apellido')
            ->orderBy('2do_apellido')
            ->orderBy('1er_nombre')
            ->paginate($perPage);
    }

    /**
     * Obtener un ciudadano por ID
     *
     * @param int $id
     * @return Ciudadano|null
     */
    public function getById(int $id): ?Ciudadano
    {
        return Ciudadano::with([
            'tipoIdentificacion','genero','paisResidencia','departamento','ciudad','barrio','zona','comuna','corregimiento','vereda','estadoCivil','grupoEtnico','discapacidad','nivelEducativo','ocupacion','regimenSalud','nivelIngresos','situacionLaboral','comunidadAsociacion','pension','estadoCiudadano'
        ])->find($id);
    }

    /**
     * Crear un nuevo ciudadano
     *
     * @param array $data
     * @return Ciudadano
     * @throws \Exception
     */
    public function create(array $data): Ciudadano
    {
        try {
            DB::beginTransaction();

            // Verificar duplicados por identificación
            if ($this->existsByIdentificacion($data['identificacion'])) { // identificacion input se mapea a numero_identificacion luego
                throw new \Exception('Ya existe un ciudadano con esta identificación.');
            }
            $payload = $this->mapInputToDb($data);
            // Asignar usuario de registro si existe autenticado
            if (Auth::check()) {
                $payload['id_usuario_registro'] = Auth::id();
            } else if (!isset($payload['id_usuario_registro'])) {
                // Fallback (opcional) - ajustar si se desea permitir null
                $payload['id_usuario_registro'] = 1; // TODO: reemplazar por un ID válido o hacer la columna nullable
            }
            $ciudadano = Ciudadano::create($payload);

            DB::commit();

            // Auditoría creación
            try {
                \App\Models\AuditLog::create([
                    'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
                    'channel' => 'admin',
                    'service' => 'Ciudadano',
                    'operation' => 'store',
                    'action' => 'create',
                    'user_id' => optional(Auth::user())->id,
                    'username' => optional(Auth::user())->name,
                    'client_ip' => request()->ip(),
                    'route' => request()->path(),
                    'method' => request()->method(),
                    'success' => true,
                    'changes' => [ 'ciudadano_id' => $ciudadano->id, 'numero_identificacion' => $ciudadano->numero_identificacion ]
                ]);
            } catch (\Throwable $e) { /* no interrumpe flujo */ }

            return $ciudadano->fresh([
                'tipoIdentificacion','genero','paisResidencia','departamento','ciudad','barrio','zona','comuna','corregimiento','vereda','estadoCivil','grupoEtnico','discapacidad','nivelEducativo','ocupacion','regimenSalud','nivelIngresos','situacionLaboral','comunidadAsociacion','pension','estadoCiudadano'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Actualizar un ciudadano
     *
     * @param int $id
     * @param array $data
     * @return Ciudadano
     * @throws \Exception
     */
    public function update(int $id, array $data): Ciudadano
    {
       
 	   // Log::info('Datos del data:', ['data' => $data]);
        try {
            DB::beginTransaction();

            $ciudadano = $this->getById($id);
            if (!$ciudadano) {
                throw new \Exception('Ciudadano no encontrado.');
            }

            // Verificar duplicados por identificación (excluyendo el actual)
            if (isset($data['identificacion']) && 
                $data['identificacion'] !== $ciudadano->numero_identificacion &&
                $this->existsByIdentificacion($data['identificacion'])) {
                throw new \Exception('Ya existe otro ciudadano con esta identificación.');
            }
            $payload = $this->mapInputToDb($data);
            // No sobrescribir id_usuario_registro en update salvo que venga explícito
            if (array_key_exists('id_usuario_registro', $data)) {
                $payload['id_usuario_registro'] = $data['id_usuario_registro'];
            }
            // Captura estado anterior para diff simple
            $before = $ciudadano->getRawOriginal();
            $ciudadano->update($payload);

            DB::commit();

            // Auditoría actualización (diff de campos cambiados del payload)
            try {
                $changed = [];
                foreach ($payload as $k=>$v) {
                    if ((string)($before[$k] ?? '') !== (string)$ciudadano->{$k}) {
                        $changed[$k] = ['old' => $before[$k] ?? null, 'new' => $ciudadano->{$k}];
                    }
                }
                \App\Models\AuditLog::create([
                    'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
                    'channel' => 'admin',
                    'service' => 'Ciudadano',
                    'operation' => 'update',
                    'action' => 'update',
                    'user_id' => optional(Auth::user())->id,
                    'username' => optional(Auth::user())->name,
                    'client_ip' => request()->ip(),
                    'route' => request()->path(),
                    'method' => request()->method(),
                    'success' => true,
                    'changes' => [ 'ciudadano_id' => $ciudadano->id, 'diff' => $changed ]
                ]);
            } catch (\Throwable $e) { /* swallow */ }

            return $ciudadano->refresh()->load([
                'tipoIdentificacion','genero','paisResidencia','departamento','ciudad','barrio','zona','comuna','corregimiento','vereda','estadoCivil','grupoEtnico','discapacidad','nivelEducativo','ocupacion','regimenSalud','nivelIngresos','situacionLaboral','comunidadAsociacion','pension','estadoCiudadano'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Eliminar un ciudadano (soft delete)
     *
     * @param int $id
     * @return bool
     * @throws \Exception
     */
    public function delete(int $id): bool
    {
        try {
            DB::beginTransaction();

            $ciudadano = $this->getById($id);
            if (!$ciudadano) {
                throw new \Exception('Ciudadano no encontrado.');
            }

            // En lugar de eliminar físicamente, marcamos como inactivo
            $ciudadano->update(['estado' => false]);

            DB::commit();

            // Auditoría soft delete
            try {\App\Models\AuditLog::create([
                'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
                'channel' => 'admin',
                'service' => 'Ciudadano',
                'operation' => 'destroy',
                'action' => 'delete',
                'user_id' => optional(Auth::user())->id,
                'username' => optional(Auth::user())->name,
                'client_ip' => request()->ip(),
                'route' => request()->path(),
                'method' => request()->method(),
                'success' => true,
                'changes' => [ 'ciudadano_id' => $ciudadano->id, 'estado' => false ]
            ]); } catch (\Throwable $e) { }

            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Activar un ciudadano
     *
     * @param int $id
     * @return Ciudadano
     * @throws \Exception
     */
    public function activate(int $id): Ciudadano
    {
        try {
            DB::beginTransaction();

            $ciudadano = $this->getById($id);
            if (!$ciudadano) {
                throw new \Exception('Ciudadano no encontrado.');
            }

            $ciudadano->update(['estado' => true]);

            DB::commit();

            // Auditoría activación
            try {\App\Models\AuditLog::create([
                'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
                'channel' => 'admin',
                'service' => 'Ciudadano',
                'operation' => 'activate',
                'action' => 'update',
                'user_id' => optional(Auth::user())->id,
                'username' => optional(Auth::user())->name,
                'client_ip' => request()->ip(),
                'route' => request()->path(),
                'method' => request()->method(),
                'success' => true,
                'changes' => [ 'ciudadano_id' => $ciudadano->id, 'estado' => true ]
            ]); } catch (\Throwable $e) { }

            return $ciudadano->refresh();
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Verificar si existe un ciudadano con la identificación dada
     *
     * @param string $identificacion
     * @return bool
     */
    public function existsByIdentificacion(string $identificacion): bool
    {
        return Ciudadano::where('numero_identificacion', $identificacion)->exists();
    }

    /**
     * Buscar ciudadanos por identificación
     *
     * @param string $identificacion
     * @return Collection
     */
    public function searchByIdentificacion(string $identificacion): Collection
    {
    return Ciudadano::where('numero_identificacion', 'LIKE', "%{$identificacion}%")
               ->orderBy('numero_identificacion')
               ->limit(25)
               ->get();
    }

    /**
     * Buscar ciudadano por número de identificación exacto
     *
     * @param string $numeroIdentificacion
     * @return Ciudadano|null
     */
    public function findByNumeroIdentificacion(string $numeroIdentificacion): ?Ciudadano
    {
        return Ciudadano::where('numero_identificacion', $numeroIdentificacion)
            ->with(['tipoIdentificacion:id,nombre'])
            ->first();
    }

    /**
     * Buscar ciudadano por tipo y número de identificación
     *
     * @param int $tipoIdentificacionId
     * @param string $numeroIdentificacion
     * @return Ciudadano|null
     */
    public function findByTipoYNumeroIdentificacion(int $tipoIdentificacionId, string $numeroIdentificacion): ?Ciudadano
    {
        return Ciudadano::where('tipo_identificacion_id', $tipoIdentificacionId)
            ->where('numero_identificacion', $numeroIdentificacion)
            ->with(['tipoIdentificacion:id,nombre'])
            ->first();
    }


    /**
     * Obtener ciudadanos por ubicación geográfica
     *
     * @param float $lat
     * @param float $lng
     * @param float $radio en kilómetros
     * @return Collection
     */
    public function getByLocation(float $lat, float $lng, float $radio = 5): Collection
    {
        return Ciudadano::whereNotNull('latitud')
                       ->whereNotNull('longitud')
                       ->selectRaw("*, (
                           6371 * acos(
                               cos(radians(?)) * 
                               cos(radians(latitud)) * 
                               cos(radians(longitud) - radians(?)) + 
                               sin(radians(?)) * 
                               sin(radians(latitud))
                           )
                       ) AS distance", [$lat, $lng, $lat])
                       ->having('distance', '<=', $radio)
                       ->orderBy('distance')
                       ->get();
    }

    /**
     * Map input (API layer names) to DB column names.
     */
    protected function mapInputToDb(array $data): array
    {
        $map = [
            // Nombres básicos
            'nombre1' => '1er_nombre',
            'nombre2' => '2do_nombre',
            'apellido1' => '1er_apellido',
            'apellido2' => '2do_apellido',
            'identificacion' => 'numero_identificacion',
            'telefono' => 'numero_contacto',
            
            // Ubicación geográfica
            'pais_id' => 'pais_residencia_id',
            'departamento_id' => 'id_departamento',
            'ciudad_id' => 'id_ciudad_reside',
            'barrio_id' => 'id_barrio',
            // id_zona, id_comuna, id_corregimiento, id_veredad ya vienen con nombre correcto
            
            // Campos sociodemográficos que ya vienen con nombre correcto de DB
            // (id_estado_civil, id_grupo_etnico, id_nivel_educativo, etc.)
            // Solo mapeamos los que tienen nombres diferentes
            'discapacidad_id' => 'id_discapacidad',
            
            // Otros campos
            'estrato' => 'estrato',
            'observacion' => 'observacion'
        ];
        
        $out = [];
        foreach ($data as $k=>$v) {
            if (array_key_exists($k,$map)) {
                $out[$map[$k]] = $v;
            } else {
                // Si no está en el map, pasar tal cual (asumiendo que ya tiene el nombre correcto de DB)
                $out[$k] = $v;
            }
        }
        
        // Backward: si llega 'observaciones' y no hay 'observacion'
        if (isset($data['observaciones']) && !isset($data['observacion'])) {
            $out['observacion'] = $data['observaciones'];
        }
        
        // Asegurar que campos que vienen del frontend con nombre correcto se preserven
        $camposDirectos = [
            'id_estado_civil', 'id_grupo_etnico', 'id_nivel_educativo',
            'id_zona', 'id_comuna', 'id_corregimiento', 'id_veredad',
            'id_regimen_salud', 'id_nivel_ingresos', 'id_situacion_laboral',
            'id_comunidades_asociacion', 'id_pension', 'id_estado_ciudadano',
            'ocupacion_id', 'genero_id', 'tipo_identificacion_id',
            'fecha_nacimiento', 'email', 'direccion', 'estado'
        ];
        
        foreach ($camposDirectos as $campo) {
            if (isset($data[$campo]) && !isset($out[$campo])) {
                $out[$campo] = $data[$campo];
            }
        }
        
        return $out;
    }

    /**
     * Buscar ciudadanos por query de texto
     *
     * @param string $query
     * @return Collection
     */
    public function buscarCiudadanos(string $query): Collection
    {
        return Ciudadano::select([
                'id',
                '1er_nombre',
                '2do_nombre',
                '1er_apellido',
                '2do_apellido',
                'numero_identificacion',
                'tipo_identificacion_id',
                'email',
                'numero_contacto'
            ])
            ->with('tipoIdentificacion:id,nombre')
            ->where(function($q) use ($query) {
                $q->where('numero_identificacion', 'LIKE', "%{$query}%")
                  ->orWhere('1er_nombre', 'LIKE', "%{$query}%")
                  ->orWhere('2do_nombre', 'LIKE', "%{$query}%")
                  ->orWhere('1er_apellido', 'LIKE', "%{$query}%")
                  ->orWhere('2do_apellido', 'LIKE', "%{$query}%");
            })
            ->where('id_estado_ciudadano', 1) // Solo activos
            ->limit(20)
            ->get();
    }

    /**
     * Obtener ciudadanos que no pertenecen a ningún hogar
     */
    public function getCiudadanosSinHogar()
    {
        return Ciudadano::select([
                'id', 
                '1er_nombre', 
                '2do_nombre', 
                '1er_apellido', 
                '2do_apellido', 
                'numero_identificacion'
            ])
            ->where('id_estado_ciudadano', 1) // Solo ciudadanos activos
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                      ->from('gup_h_hogares')
                      ->whereRaw('gup_h_hogares.id_cabeza_hogar = gup_ciudadanos.id');
            })
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                      ->from('gup_h_miembros_hogar')
                      ->whereRaw('gup_h_miembros_hogar.id_ciudadano = gup_ciudadanos.id');
            })
            ->orderBy('1er_nombre')
            ->orderBy('1er_apellido')
            ->get()
            ->map(function ($ciudadano) {
                return [
                    'id' => $ciudadano->id,
                    'nombre_completo' => trim(
                        ($ciudadano->{'1er_nombre'} ?? '') . ' ' . 
                        ($ciudadano->{'2do_nombre'} ?? '') . ' ' . 
                        ($ciudadano->{'1er_apellido'} ?? '') . ' ' . 
                        ($ciudadano->{'2do_apellido'} ?? '')
                    ),
                    'identificacion' => $ciudadano->numero_identificacion
                ];
            });
    }

    /**
     * Generar PDF con listado de ciudadanos
     *
     * @param array $filtros
     * @return string PDF generado
     * @throws \Exception
     */
    public function generarPDFListado(array $filtros = []): string
    {
        $query = Ciudadano::with([
            'tipoIdentificacion',
            'genero',
            'paisResidencia',
            'departamento',
            'ciudad',
            'barrio',
            'estadoCivil',
            'grupoEtnico',
            'discapacidad',
            'nivelEducativo',
            'ocupacion'
        ]);

        // Aplicar filtros
        if (!empty($filtros['search'])) {
            $search = $filtros['search'];
            $query->where(function($q) use ($search) {
                $q->where('numero_identificacion', 'LIKE', "%{$search}%")
                  ->orWhere('1er_nombre', 'LIKE', "%{$search}%")
                  ->orWhere('2do_nombre', 'LIKE', "%{$search}%")
                  ->orWhere('1er_apellido', 'LIKE', "%{$search}%")
                  ->orWhere('2do_apellido', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($filtros['tipo_identificacion_id'])) {
            $query->where('tipo_identificacion_id', $filtros['tipo_identificacion_id']);
        }

        if (!empty($filtros['identificacion'])) {
            $query->where('numero_identificacion', 'LIKE', "%{$filtros['identificacion']}%");
        }

        if (!empty($filtros['genero_id'])) {
            $query->where('genero_id', $filtros['genero_id']);
        }

        if (!empty($filtros['id_estado_civil'])) {
            $query->where('id_estado_civil', $filtros['id_estado_civil']);
        }

        if (!empty($filtros['departamento_id'])) {
            $query->where('id_departamento', $filtros['departamento_id']);
        }

        if (!empty($filtros['ciudad_id'])) {
            $query->where('id_ciudad_reside', $filtros['ciudad_id']);
        }

        if (!empty($filtros['id_grupo_etnico'])) {
            $query->where('id_grupo_etnico', $filtros['id_grupo_etnico']);
        }

        if (isset($filtros['estado']) && $filtros['estado'] !== '') {
            // Convertir estado booleano a id_estado_ciudadano (1=Activo, 2=Inactivo)
            $estadoId = ($filtros['estado'] == true || $filtros['estado'] == '1') ? 1 : 2;
            $query->where('id_estado_ciudadano', $estadoId);
        }

        $ciudadanos = $query->orderBy('created_at', 'desc')->get();

        // Cargar vista blade para PDF
        $html = view('ciudadanos.pdf-listado', [
            'ciudadanos' => $ciudadanos,
            'filtros' => $filtros
        ])->render();

        // Generar PDF con DomPDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
        $pdf->setPaper('letter', 'landscape');

        return $pdf->output();
    }
}
