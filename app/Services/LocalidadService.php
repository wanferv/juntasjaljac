<?php

namespace App\Services;

use App\Models\Localidad;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Exception;

class LocalidadService
{
    /**
     * Listar localidades con paginación y filtros
     *
     * @param array $filtros
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function listar(array $filtros = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Localidad::with('ciudad:id_ciudad,name');

        // Filtro por búsqueda
        if (!empty($filtros['search'])) {
            $query->buscar($filtros['search']);
        }

        // Filtro por ciudad
        if (!empty($filtros['id_ciudad'])) {
            $query->porCiudad($filtros['id_ciudad']);
        }

        // Ordenamiento
        $orderBy = $filtros['order_by'] ?? 'name';
        $orderDir = $filtros['order_dir'] ?? 'asc';
        $query->orderBy($orderBy, $orderDir);

        return $query->paginate($perPage);
    }

    /**
     * Obtener todas las localidades (sin paginación)
     *
     * @param int|null $idCiudad
     * @return Collection
     */
    public function obtenerTodas(?int $idCiudad = null): Collection
    {
        $query = Localidad::query();

        if ($idCiudad) {
            $query->porCiudad($idCiudad);
        }

        return $query->orderBy('name', 'asc')->get();
    }

    /**
     * Obtener una localidad por ID
     *
     * @param int $id
     * @return Localidad|null
     */
    public function obtenerPorId(int $id): ?Localidad
    {
        return Localidad::with('ciudad')->find($id);
    }

    /**
     * Crear una nueva localidad
     *
     * @param array $datos
     * @return Localidad
     * @throws Exception
     */
    public function crear(array $datos): Localidad
    {
        DB::beginTransaction();
        try {
            $localidad = Localidad::create($datos);
            DB::commit();
            return $localidad->load('ciudad');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Error al crear la localidad: " . $e->getMessage());
        }
    }

    /**
     * Actualizar una localidad existente
     *
     * @param int $id
     * @param array $datos
     * @return Localidad
     * @throws Exception
     */
    public function actualizar(int $id, array $datos): Localidad
    {
        DB::beginTransaction();
        try {
            $localidad = Localidad::findOrFail($id);
            $localidad->update($datos);
            DB::commit();
            return $localidad->load('ciudad');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Error al actualizar la localidad: " . $e->getMessage());
        }
    }

    /**
     * Eliminar una localidad
     *
     * @param int $id
     * @return bool
     * @throws Exception
     */
    public function eliminar(int $id): bool
    {
        DB::beginTransaction();
        try {
            $localidad = Localidad::findOrFail($id);
            
            // Verificar si tiene juntas asociadas
            if ($localidad->juntas()->exists()) {
                throw new Exception("No se puede eliminar la localidad porque tiene juntas asociadas");
            }
            
            $localidad->delete();
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
