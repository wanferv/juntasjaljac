<?php

namespace App\Services;

use App\Models\PoblacionObjetivo;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PoblacionObjetivoService
{
    /**
     * Listar población objetivo con paginación y búsqueda
     *
     * @param array $filtros
     * @return LengthAwarePaginator
     */
    public function listar(array $filtros = []): LengthAwarePaginator
    {
        $query = PoblacionObjetivo::query();

        // Filtro por nombre
        if (!empty($filtros['nombre'])) {
            $query->where('name', 'like', '%' . $filtros['nombre'] . '%');
        }

        // Filtro por descripción
        if (!empty($filtros['descripcion'])) {
            $query->where('descripcion', 'like', '%' . $filtros['descripcion'] . '%');
        }

        // Ordenamiento
        $ordenarPor = $filtros['ordenar_por'] ?? 'name';
        $ordenDireccion = $filtros['orden_direccion'] ?? 'asc';
        $query->orderBy($ordenarPor, $ordenDireccion);

        // Paginación
        $porPagina = $filtros['por_pagina'] ?? 15;
        
        return $query->paginate($porPagina);
    }

    /**
     * Obtener todas las poblaciones objetivo sin paginación
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function obtenerTodas()
    {
        return PoblacionObjetivo::orderBy('name', 'asc')->get();
    }

    /**
     * Buscar población objetivo por ID
     *
     * @param int $id
     * @return PoblacionObjetivo|null
     */
    public function buscar(int $id): ?PoblacionObjetivo
    {
        return PoblacionObjetivo::find($id);
    }

    /**
     * Crear nueva población objetivo
     *
     * @param array $datos
     * @return PoblacionObjetivo
     * @throws \Exception
     */
    public function crear(array $datos): PoblacionObjetivo
    {
        // Validar que el nombre no exista
        if ($this->existeNombre($datos['name'])) {
            throw new \Exception('Ya existe una población objetivo con este nombre.');
        }

        return PoblacionObjetivo::create($datos);
    }

    /**
     * Actualizar población objetivo existente
     *
     * @param int $id
     * @param array $datos
     * @return PoblacionObjetivo
     * @throws \Exception
     */
    public function actualizar(int $id, array $datos): PoblacionObjetivo
    {
        $poblacion = $this->buscar($id);
        
        if (!$poblacion) {
            throw new \Exception('Población objetivo no encontrada.');
        }

        // Validar que el nombre no exista (excluyendo el registro actual)
        if (isset($datos['name']) && $this->existeNombre($datos['name'], $id)) {
            throw new \Exception('Ya existe una población objetivo con este nombre.');
        }

        $poblacion->update($datos);
        
        return $poblacion->fresh();
    }

    /**
     * Eliminar población objetivo
     *
     * @param int $id
     * @return bool
     * @throws \Exception
     */
    public function eliminar(int $id): bool
    {
        $poblacion = $this->buscar($id);
        
        if (!$poblacion) {
            throw new \Exception('Población objetivo no encontrada.');
        }

        // Verificar si tiene ofertas asociadas
        $cantidadOfertas = $poblacion->ofertas()->count();
        
        if ($cantidadOfertas > 0) {
            throw new \Exception("No se puede eliminar la población objetivo porque tiene {$cantidadOfertas} oferta(s) asociada(s).");
        }

        return $poblacion->delete();
    }

    /**
     * Contar total de poblaciones objetivo
     *
     * @return int
     */
    public function contar(): int
    {
        return PoblacionObjetivo::count();
    }

    /**
     * Verificar si existe un nombre de población objetivo
     *
     * @param string $nombre
     * @param int|null $excluirId
     * @return bool
     */
    private function existeNombre(string $nombre, ?int $excluirId = null): bool
    {
        $query = PoblacionObjetivo::where('name', $nombre);
        
        if ($excluirId) {
            $query->where('id', '!=', $excluirId);
        }
        
        return $query->exists();
    }
}
