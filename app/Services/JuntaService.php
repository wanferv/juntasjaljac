<?php

namespace App\Services;

use App\Models\Junta;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Exception;

class JuntaService
{
    /**
     * Listar juntas con paginación y filtros
     *
     * @param array $filtros
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function listar(array $filtros = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Junta::with([
            'tipoJunta:id,name',
            'estado:id,name',
            'ciudad:id_ciudad,nombre_ciudad as name',
            'localidad:id,name',
            'comuna:id,nombre',
            'barrio:id,nombre',
            'vereda:id,nombre',
            'corregimiento:id,nombre',
            'zona:id,nombre'
        ]);

        // Filtro por búsqueda general
        if (!empty($filtros['search'])) {
            $query->buscar($filtros['search']);
        }

        // Filtro por nombre específico
        if (!empty($filtros['nombre'])) {
            $query->where('name', 'LIKE', '%' . $filtros['nombre'] . '%');
        }

        // Filtro por tipo de junta
        if (!empty($filtros['id_tipo_junta'])) {
            $query->porTipo($filtros['id_tipo_junta']);
        }

        // Filtro por estado
        if (!empty($filtros['id_estado_junta'])) {
            $query->porEstado($filtros['id_estado_junta']);
        }

        // Filtro por ciudad
        if (!empty($filtros['id_ciudad'])) {
            $query->porCiudad($filtros['id_ciudad']);
        }

        // Filtro por localidad
        if (!empty($filtros['id_localidad'])) {
            $query->porLocalidad($filtros['id_localidad']);
        }

        // Filtro por comuna
        if (!empty($filtros['id_comuna'])) {
            $query->where('id_comuna', $filtros['id_comuna']);
        }

        // Filtro por barrio
        if (!empty($filtros['id_barrio'])) {
            $query->where('id_barrio', $filtros['id_barrio']);
        }

        // Ordenamiento
        $orderBy = $filtros['order_by'] ?? 'name';
        $orderDir = $filtros['order_dir'] ?? 'asc';
        $query->orderBy($orderBy, $orderDir);

        return $query->paginate($perPage);
    }

    /**
     * Obtener todas las juntas (sin paginación)
     *
     * @param bool $soloActivas
     * @return Collection
     */
    public function obtenerTodas(bool $soloActivas = true): Collection
    {
        $query = Junta::with([
            'tipoJunta:id,name',
            'estado:id,name'
        ]);

        if ($soloActivas) {
            $query->activas();
        }

        return $query->orderBy('name', 'asc')->get();
    }

    /**
     * Obtener una junta por ID
     *
     * @param int $id
     * @return Junta|null
     */
    public function obtenerPorId(int $id): ?Junta
    {
        return Junta::with([
            'tipoJunta',
            'estado',
            'ciudad',
            'localidad',
            'comuna',
            'barrio',
            'vereda',
            'corregimiento',
            'zona'
        ])->find($id);
    }

    /**
     * Crear una nueva junta
     *
     * @param array $datos
     * @return Junta
     * @throws Exception
     */
    public function crear(array $datos): Junta
    {
        DB::beginTransaction();
        try {
            $junta = Junta::create($datos);
            DB::commit();
            return $junta->load([
                'tipoJunta',
                'estado',
                'ciudad',
                'localidad'
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Error al crear la junta: " . $e->getMessage());
        }
    }

    /**
     * Actualizar una junta existente
     *
     * @param int $id
     * @param array $datos
     * @return Junta
     * @throws Exception
     */
    public function actualizar(int $id, array $datos): Junta
    {
        DB::beginTransaction();
        try {
            $junta = Junta::findOrFail($id);
            $junta->update($datos);
            DB::commit();
            return $junta->load([
                'tipoJunta',
                'estado',
                'ciudad',
                'localidad'
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Error al actualizar la junta: " . $e->getMessage());
        }
    }

    /**
     * Eliminar una junta
     *
     * @param int $id
     * @return bool
     * @throws Exception
     */
    public function eliminar(int $id): bool
    {
        DB::beginTransaction();
        try {
            $junta = Junta::findOrFail($id);
            $junta->delete();
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Error al eliminar la junta: " . $e->getMessage());
        }
    }

    /**
     * Cambiar el estado de una junta
     *
     * @param int $id
     * @param int $idEstado
     * @return Junta
     * @throws Exception
     */
    public function cambiarEstado(int $id, int $idEstado): Junta
    {
        DB::beginTransaction();
        try {
            $junta = Junta::findOrFail($id);
            $junta->update(['id_estado_junta' => $idEstado]);
            DB::commit();
            return $junta->load('estado');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Error al cambiar el estado de la junta: " . $e->getMessage());
        }
    }

    /**
     * Obtener estadísticas de juntas
     *
     * @return array
     */
    public function obtenerEstadisticas(): array
    {
        return [
            'total' => Junta::count(),
            'activas' => Junta::activas()->count(),
            'por_tipo' => Junta::select('id_tipo_junta', DB::raw('count(*) as total'))
                ->with('tipoJunta:id,name')
                ->groupBy('id_tipo_junta')
                ->get()
                ->map(function ($item) {
                    return [
                        'tipo' => $item->tipoJunta->name ?? 'Sin tipo',
                        'total' => $item->total
                    ];
                }),
            'por_estado' => Junta::select('id_estado_junta', DB::raw('count(*) as total'))
                ->with('estado:id,name')
                ->groupBy('id_estado_junta')
                ->get()
                ->map(function ($item) {
                    return [
                        'estado' => $item->estado->name ?? 'Sin estado',
                        'total' => $item->total
                    ];
                }),
        ];
    }
}
