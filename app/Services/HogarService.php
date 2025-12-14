<?php

namespace App\Services;

use App\Models\Hogar;
use App\Models\MiembroHogar;
use App\Models\Ciudadano;
use App\Models\TipoMiembro;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Exception;

class HogarService
{
    /**
     * Obtener hogares con paginación y filtros
     */
    public function getHogaresConPaginacion(int $perPage = 15, ?string $search = '', array $filters = [])
    {
        // Normalizar parámetros
        $search = $search ?? '';
        
        $query = Hogar::with([
            'cabezaHogar:id,1er_nombre,2do_nombre,1er_apellido,2do_apellido,numero_identificacion,numero_contacto',
            'cabezaHogar.ciudad:id,nombre',
            'miembros'
        ]);

        // Agregar búsqueda general
        if (!empty($search)) {
            $query->whereHas('cabezaHogar', function ($q) use ($search) {
                $q->where('numero_identificacion', 'LIKE', "%{$search}%")
                  ->orWhere('1er_nombre', 'LIKE', "%{$search}%")
                  ->orWhere('1er_apellido', 'LIKE', "%{$search}%")
                  ->orWhereRaw("CONCAT(1er_nombre, ' ', 1er_apellido) LIKE ?", ["%{$search}%"]);
            })
            ->orWhere('id', 'LIKE', "%{$search}%")
            ->orWhere('direccion', 'LIKE', "%{$search}%");
        }

        // Filtro por ID específico
        if (!empty($filters['id'])) {
            $query->where('id', $filters['id']);
        }

        // Filtro por cabeza de hogar
        if (!empty($filters['cabeza_hogar'])) {
            $query->whereHas('cabezaHogar', function ($q) use ($filters) {
                $q->where('1er_nombre', 'LIKE', "%{$filters['cabeza_hogar']}%")
                  ->orWhere('1er_apellido', 'LIKE', "%{$filters['cabeza_hogar']}%")
                  ->orWhereRaw("CONCAT(1er_nombre, ' ', 1er_apellido) LIKE ?", ["%{$filters['cabeza_hogar']}%"]);
            });
        }

        // Filtro por ciudad
        if (!empty($filters['ciudad_id'])) {
            $query->whereHas('cabezaHogar', function ($q) use ($filters) {
                $q->where('ciudad_id', $filters['ciudad_id']);
            });
        }

        // Filtro por número de miembros
        if (!empty($filters['num_miembros'])) {
            $numMiembros = $filters['num_miembros'];
            if ($numMiembros === '1') {
                $query->having('total_miembros', '=', 1);
            } elseif ($numMiembros === '2-3') {
                $query->having('total_miembros', '>=', 2)->having('total_miembros', '<=', 3);
            } elseif ($numMiembros === '4-5') {
                $query->having('total_miembros', '>=', 4)->having('total_miembros', '<=', 5);
            } elseif ($numMiembros === '6+') {
                $query->having('total_miembros', '>=', 6);
            }
        }

        // Ordenar por ID descendente
        $query->orderBy('id', 'desc');

        // Obtener resultados paginados
        $hogares = $query->paginate($perPage);

        // Transformar los datos para incluir información adicional
        $hogares->getCollection()->transform(function ($hogar) {
            return [
                'id' => $hogar->id,
                'cabeza_hogar_nombre' => trim(($hogar->cabezaHogar->{'1er_nombre'} ?? '') . ' ' . 
                                            ($hogar->cabezaHogar->{'2do_nombre'} ?? '') . ' ' . 
                                            ($hogar->cabezaHogar->{'1er_apellido'} ?? '') . ' ' . 
                                            ($hogar->cabezaHogar->{'2do_apellido'} ?? '')),
                'cabeza_identificacion' => $hogar->cabezaHogar->numero_identificacion ?? '',
                'cabeza_telefono' => $hogar->cabezaHogar->numero_contacto ?? '',
                'cabeza_iniciales' => $this->getIniciales($hogar->cabezaHogar),
                'total_miembros' => $hogar->total_miembros,
                'direccion' => $hogar->direccion,
                'ciudad_nombre' => $hogar->cabezaHogar->ciudad->nombre ?? '',
                'activo' => (bool) $hogar->activo,
                'created_at' => $hogar->created_at,
                'updated_at' => $hogar->updated_at
            ];
        });

        return $hogares;
    }

    /**
     * Obtener iniciales de un ciudadano
     */
    private function getIniciales($ciudadano): string
    {
        if (!$ciudadano) return 'H';
        
        $nombre = $ciudadano->{'1er_nombre'} ?? '';
        $apellido = $ciudadano->{'1er_apellido'} ?? '';
        
        return strtoupper(substr($nombre, 0, 1) . substr($apellido, 0, 1)) ?: 'H';
    }

    /**
     * Obtener hogares de un ciudadano específico
     */
    public function getHogaresPorCiudadano(int $ciudadanoId): array
    {
        $resultados = [];

        // Obtener hogares donde el ciudadano es cabeza
        $hogaresComoCabeza = Hogar::where('id_cabeza_hogar', $ciudadanoId)
            ->with(['cabezaHogar', 'miembros.ciudadano', 'miembros.tipoMiembro'])
            ->get();

        foreach ($hogaresComoCabeza as $hogar) {
            $resultados[] = [
                'id' => $hogar->id,
                'es_cabeza' => true,
                'tipo_miembro' => 'Cabeza de Hogar',
                'cabeza_hogar_nombre' => ($hogar->cabezaHogar->{'1er_nombre'} ?? '') . ' ' . ($hogar->cabezaHogar->{'1er_apellido'} ?? ''),
                'total_miembros' => $hogar->total_miembros,
                'miembros' => $hogar->miembros
            ];
        }

        // Obtener hogares donde el ciudadano es miembro
        $hogaresComoMiembro = MiembroHogar::where('id_ciudadano', $ciudadanoId)
            ->with(['hogar.cabezaHogar', 'hogar.miembros.ciudadano', 'tipoMiembro'])
            ->get();

        foreach ($hogaresComoMiembro as $miembroHogar) {
            $hogar = $miembroHogar->hogar;
            $resultados[] = [
                'id' => $hogar->id,
                'es_cabeza' => false,
                'tipo_miembro' => $miembroHogar->tipoMiembro->name ?? 'Miembro',
                'cabeza_hogar_nombre' => ($hogar->cabezaHogar->{'1er_nombre'} ?? '') . ' ' . ($hogar->cabezaHogar->{'1er_apellido'} ?? ''),
                'total_miembros' => $hogar->total_miembros,
                'miembros' => $hogar->miembros
            ];
        }

        return $resultados;
    }

    /**
     * Crear un nuevo hogar
     */
    public function crearHogar(int $cabezaHogarId, array $miembros = []): Hogar
    {
        return DB::transaction(function () use ($cabezaHogarId, $miembros) {
            // Verificar que el ciudadano existe
            $cabezaHogar = Ciudadano::findOrFail($cabezaHogarId);

            // Crear el hogar
            $hogar = Hogar::create([
                'id_cabeza_hogar' => $cabezaHogarId
            ]);

            // Agregar miembros si se proporcionaron
            foreach ($miembros as $miembro) {
                $this->agregarMiembroAHogar(
                    $hogar->id,
                    $miembro['id_ciudadano'],
                    $miembro['id_tipo_miembro']
                );
            }

            return $hogar->load(['cabezaHogar', 'miembros.ciudadano', 'miembros.tipoMiembro']);
        });
    }

    /**
     * Agregar un miembro a un hogar existente
     */
    public function agregarMiembroAHogar(int $hogarId, int $ciudadanoId, int $tipoMiembroId): MiembroHogar
    {
        // Verificar que el hogar existe
        $hogar = Hogar::findOrFail($hogarId);

        // Verificar que el ciudadano existe
        $ciudadano = Ciudadano::findOrFail($ciudadanoId);

        // Verificar que el tipo de miembro existe
        $tipoMiembro = TipoMiembro::findOrFail($tipoMiembroId);

        // Verificar que el ciudadano no es ya la cabeza de este hogar
        if ($hogar->id_cabeza_hogar == $ciudadanoId) {
            throw new Exception('El ciudadano ya es cabeza de este hogar');
        }

        // Verificar que el ciudadano no es ya miembro de este hogar
        $yaEsMiembro = MiembroHogar::where('id_hogar', $hogarId)
            ->where('id_ciudadano', $ciudadanoId)
            ->exists();

        if ($yaEsMiembro) {
            throw new Exception('El ciudadano ya es miembro de este hogar');
        }

        // Crear el miembro
        return MiembroHogar::create([
            'id_hogar' => $hogarId,
            'id_ciudadano' => $ciudadanoId,
            'id_tipo_miembro' => $tipoMiembroId
        ]);
    }

    /**
     * Remover un miembro de un hogar
     */
    public function removerMiembroDeHogar(int $hogarId, int $ciudadanoId): bool
    {
        $miembro = MiembroHogar::where('id_hogar', $hogarId)
            ->where('id_ciudadano', $ciudadanoId)
            ->first();

        if (!$miembro) {
            throw new Exception('El ciudadano no es miembro de este hogar');
        }

        return $miembro->delete();
    }

    /**
     * Eliminar un hogar completo
     */
    public function eliminarHogar(int $hogarId): bool
    {
        return DB::transaction(function () use ($hogarId) {
            $hogar = Hogar::findOrFail($hogarId);

            // Eliminar todos los miembros primero
            MiembroHogar::where('id_hogar', $hogarId)->delete();

            // Eliminar el hogar
            return $hogar->delete();
        });
    }

    /**
     * Obtener miembros de un hogar específico
     */
    public function getMiembrosHogar(int $hogarId): \Illuminate\Support\Collection
    {
        $hogar = Hogar::with(['cabezaHogar', 'miembros.ciudadano', 'miembros.tipoMiembro'])
            ->findOrFail($hogarId);

        $miembros = collect();

        // Agregar cabeza de hogar
        $miembros->push([
            'id_ciudadano' => $hogar->cabezaHogar->id,
            'nombre_completo' => trim($hogar->cabezaHogar['1er_nombre'] . ' ' . 
                                    ($hogar->cabezaHogar['2do_nombre'] ?? '') . ' ' . 
                                    $hogar->cabezaHogar['1er_apellido'] . ' ' . 
                                    ($hogar->cabezaHogar['2do_apellido'] ?? '')),
            'numero_identificacion' => $hogar->cabezaHogar->numero_identificacion,
            'telefono' => $hogar->cabezaHogar->telefono,
            'email' => $hogar->cabezaHogar->email,
            'tipo_miembro' => 'Cabeza de Hogar',
            'es_cabeza' => true
        ]);

        // Agregar otros miembros
        foreach ($hogar->miembros as $miembro) {
            $ciudadano = $miembro->ciudadano;
            $miembros->push([
                'id_ciudadano' => $ciudadano->id,
                'nombre_completo' => trim($ciudadano['1er_nombre'] . ' ' . 
                                        ($ciudadano['2do_nombre'] ?? '') . ' ' . 
                                        $ciudadano['1er_apellido'] . ' ' . 
                                        ($ciudadano['2do_apellido'] ?? '')),
                'numero_identificacion' => $ciudadano->numero_identificacion,
                'telefono' => $ciudadano->telefono,
                'email' => $ciudadano->email,
                'tipo_miembro' => $miembro->tipoMiembro->name ?? 'Miembro',
                'es_cabeza' => false
            ]);
        }

        return $miembros;
    }

    /**
     * Buscar ciudadanos para agregar a un hogar
     */
    public function buscarCiudadanos(string $query): Collection
    {
        return Ciudadano::with(['tipoIdentificacion', 'genero', 'ciudad.departamento'])
            ->where(function ($q) use ($query) {
                $q->where('1er_nombre', 'LIKE', "%{$query}%")
                  ->orWhere('2do_nombre', 'LIKE', "%{$query}%")
                  ->orWhere('1er_apellido', 'LIKE', "%{$query}%")
                  ->orWhere('2do_apellido', 'LIKE', "%{$query}%")
                  ->orWhere('numero_identificacion', 'LIKE', "%{$query}%");
            })
            ->where('id_estado_ciudadano', 1) // Solo ciudadanos activos
            ->limit(20)
            ->get();
    }

    /**
     * Obtener todos los tipos de miembros
     */
    public function getTiposMiembros(): Collection
    {
        return TipoMiembro::orderBy('name')->get();
    }

    /**
     * Actualizar información del hogar
     */
    public function actualizarHogar(int $hogarId, array $datos)
    {
        $hogar = Hogar::findOrFail($hogarId);
        
        // Si se está cambiando la cabeza de hogar, manejar la transición
        if (isset($datos['cabeza_hogar_id']) && $datos['cabeza_hogar_id'] != $hogar->cabeza_hogar_id) {
            // Verificar que el nuevo ciudadano esté disponible
            $nuevoCabeza = Ciudadano::findOrFail($datos['cabeza_hogar_id']);
            
            // Actualizar miembros del hogar
            if ($hogar->cabeza_hogar_id) {
                // El anterior cabeza de hogar pasa a ser miembro regular
                MiembroHogar::updateOrCreate(
                    [
                        'hogar_id' => $hogar->id,
                        'ciudadano_id' => $hogar->cabeza_hogar_id
                    ],
                    [
                        'tipo_miembro_id' => 1, // Tipo miembro regular
                        'es_cabeza' => false,
                        'activo' => true
                    ]
                );
            }
            
            // Hacer el nuevo ciudadano cabeza de hogar
            MiembroHogar::updateOrCreate(
                [
                    'hogar_id' => $hogar->id,
                    'ciudadano_id' => $datos['cabeza_hogar_id']
                ],
                [
                    'tipo_miembro_id' => 1, // Tipo cabeza de hogar
                    'es_cabeza' => true,
                    'activo' => true
                ]
            );
        }

        $hogar->update($datos);
        
        return $hogar->load([
            'cabezaHogar:id,1er_nombre,2do_nombre,1er_apellido,2do_apellido,numero_identificacion,numero_contacto',
            'cabezaHogar.ciudad:id,nombre',
            'miembros'
        ]);
    }

    /**
     * Alternar estado del hogar
     */
    public function toggleEstadoHogar(int $hogarId)
    {
        $hogar = Hogar::findOrFail($hogarId);
        $hogar->activo = !$hogar->activo;
        $hogar->save();
        
        return $hogar->load([
            'cabezaHogar:id,1er_nombre,2do_nombre,1er_apellido,2do_apellido,numero_identificacion,numero_contacto',
            'cabezaHogar.ciudad:id,nombre',
            'miembros'
        ]);
    }

    /**
     * Obtener hogar por ID con relaciones
     */
    public function obtenerHogarPorId(int $hogarId)
    {
        return Hogar::with([
            'cabezaHogar:id,1er_nombre,2do_nombre,1er_apellido,2do_apellido,numero_identificacion,numero_contacto',
            'cabezaHogar.ciudad:id,nombre',
            'miembros.ciudadano:id,1er_nombre,2do_nombre,1er_apellido,2do_apellido,numero_identificacion,numero_contacto',
            'miembros.tipoMiembro'
        ])->findOrFail($hogarId);
    }
}