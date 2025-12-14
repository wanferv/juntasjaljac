<?php

namespace App\Services;

use App\Models\TipoRequerimiento;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Exception;

class TipoRequerimientoService
{
    /**
     * Listar tipos de requerimientos con paginación y filtros
     *
     * @param array $filtros
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function listar(array $filtros = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = TipoRequerimiento::with('categoria');

        // Filtro por categoría (puede ser ID o nombre)
        if (!empty($filtros['categoria'])) {
            // Si es numérico, filtrar por categoria_id
            if (is_numeric($filtros['categoria'])) {
                $query->where('categoria_id', $filtros['categoria']);
            } else {
                // Si es string, filtrar por nombre de categoría
                $query->whereHas('categoria', function ($q) use ($filtros) {
                    $q->where('name', $filtros['categoria']);
                });
            }
        }

        // Filtro por búsqueda en nombre o descripción
        if (!empty($filtros['search'])) {
            $query->buscar($filtros['search']);
        }

        // Filtro por nombre específico
        if (!empty($filtros['nombre'])) {
            $query->where('gup_o_tipos_requerimientos.name', 'LIKE', '%' . $filtros['nombre'] . '%');
        }

        // Filtro por estado activo
        if (isset($filtros['activo'])) {
            $query->where('gup_o_tipos_requerimientos.activo', $filtros['activo']);
        } else {
            // Por defecto solo activos
            $query->activo();
        }

        // Filtro por permite archivo
        if (isset($filtros['permite_archivo'])) {
            $query->where('gup_o_tipos_requerimientos.permite_archivo', $filtros['permite_archivo']);
        }

        // Ordenamiento
        $orderBy = $filtros['order_by'] ?? 'categoria_id';
        $orderDir = $filtros['order_dir'] ?? 'asc';
        
        // Si se ordena por categoría, hacer JOIN
        if ($orderBy === 'categoria' || $orderBy === 'categoria_id') {
            $query->leftJoin('gup_o_categorias_requerimientos', 'gup_o_tipos_requerimientos.categoria_id', '=', 'gup_o_categorias_requerimientos.id')
                  ->orderBy('gup_o_categorias_requerimientos.name', $orderDir)
                  ->select('gup_o_tipos_requerimientos.*');
        } else {
            $query->orderBy($orderBy, $orderDir);
        }

        // Ordenamiento secundario por nombre
        if ($orderBy !== 'name') {
            $query->orderBy('gup_o_tipos_requerimientos.name', 'asc');
        }

        return $query->paginate($perPage);
    }

    /**
     * Obtener todos los tipos de requerimientos (sin paginación)
     *
     * @param bool $soloActivos
     * @return Collection
     */
    public function obtenerTodos(bool $soloActivos = true): Collection
    {
        $query = TipoRequerimiento::with('categoria');

        if ($soloActivos) {
            $query->activo();
        }

        return $query->leftJoin('gup_o_categorias_requerimientos', 'gup_o_tipos_requerimientos.categoria_id', '=', 'gup_o_categorias_requerimientos.id')
                    ->orderBy('gup_o_categorias_requerimientos.name', 'asc')
                    ->orderBy('gup_o_tipos_requerimientos.name', 'asc')
                    ->select('gup_o_tipos_requerimientos.*')
                    ->get();
    }

    /**
     * Obtener tipos por categoría
     *
     * @param string|int $categoria ID o nombre de categoría
     * @return Collection
     */
    public function obtenerPorCategoria($categoria): Collection
    {
        $query = TipoRequerimiento::with('categoria')->activo();
        
        if (is_numeric($categoria)) {
            $query->where('categoria_id', $categoria);
        } else {
            $query->whereHas('categoria', function ($q) use ($categoria) {
                $q->where('name', $categoria);
            });
        }
        
        return $query->orderBy('name', 'asc')->get();
    }

    /**
     * Obtener un tipo de requerimiento por ID
     *
     * @param int $id
     * @return TipoRequerimiento|null
     */
    public function obtenerPorId(int $id): ?TipoRequerimiento
    {
        return TipoRequerimiento::find($id);
    }

    /**
     * Crear un nuevo tipo de requerimiento
     *
     * @param array $datos
     * @return TipoRequerimiento
     * @throws Exception
     */
    public function crear(array $datos): TipoRequerimiento
    {
        // Validar que el nombre sea único
        if (TipoRequerimiento::where('name', $datos['name'])->exists()) {
            throw new Exception('Ya existe un tipo de requerimiento con ese nombre');
        }

        return TipoRequerimiento::create($datos);
    }

    /**
     * Actualizar un tipo de requerimiento
     *
     * @param int $id
     * @param array $datos
     * @return TipoRequerimiento
     * @throws Exception
     */
    public function actualizar(int $id, array $datos): TipoRequerimiento
    {
        $tipoRequerimiento = $this->obtenerPorId($id);

        if (!$tipoRequerimiento) {
            throw new Exception('Tipo de requerimiento no encontrado');
        }

        // Validar nombre único (excepto el actual)
        if (isset($datos['name'])) {
            $existe = TipoRequerimiento::where('name', $datos['name'])
                ->where('id', '!=', $id)
                ->exists();

            if ($existe) {
                throw new Exception('Ya existe otro tipo de requerimiento con ese nombre');
            }
        }

        $tipoRequerimiento->update($datos);

        return $tipoRequerimiento->fresh();
    }

    /**
     * Eliminar un tipo de requerimiento
     *
     * @param int $id
     * @return bool
     * @throws Exception
     */
    public function eliminar(int $id): bool
    {
        $tipoRequerimiento = $this->obtenerPorId($id);

        if (!$tipoRequerimiento) {
            throw new Exception('Tipo de requerimiento no encontrado');
        }

        // Verificar si está asociado a alguna oferta
        $ofertasCount = DB::table('gup_o_oferta_requerimientos')
            ->where('id_tipo_requerimiento', $id)
            ->count();

        if ($ofertasCount > 0) {
            throw new Exception("No se puede eliminar porque está asociado a {$ofertasCount} oferta(s)");
        }

        return $tipoRequerimiento->delete();
    }

    /**
     * Desactivar un tipo de requerimiento (soft delete lógico)
     *
     * @param int $id
     * @return TipoRequerimiento
     * @throws Exception
     */
    public function desactivar(int $id): TipoRequerimiento
    {
        $tipoRequerimiento = $this->obtenerPorId($id);

        if (!$tipoRequerimiento) {
            throw new Exception('Tipo de requerimiento no encontrado');
        }

        $tipoRequerimiento->update(['activo' => false]);

        return $tipoRequerimiento->fresh();
    }

    /**
     * Activar un tipo de requerimiento
     *
     * @param int $id
     * @return TipoRequerimiento
     * @throws Exception
     */
    public function activar(int $id): TipoRequerimiento
    {
        $tipoRequerimiento = TipoRequerimiento::find($id);

        if (!$tipoRequerimiento) {
            throw new Exception('Tipo de requerimiento no encontrado');
        }

        $tipoRequerimiento->update(['activo' => true]);

        return $tipoRequerimiento->fresh();
    }

    /**
     * Buscar tipos de requerimientos por término
     *
     * @param string $termino
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function buscar(string $termino, int $perPage = 15): LengthAwarePaginator
    {
        return TipoRequerimiento::activo()
            ->buscar($termino)
            ->orderBy('categoria', 'asc')
            ->orderBy('name', 'asc')
            ->paginate($perPage);
    }

    /**
     * Contar tipos de requerimientos por categoría
     *
     * @return Collection
     */
    public function contarPorCategoria(): Collection
    {
        return TipoRequerimiento::activo()
            ->select('categoria', DB::raw('count(*) as total'))
            ->groupBy('categoria')
            ->orderBy('categoria', 'asc')
            ->get();
    }

    /**
     * Obtener lista de categorías disponibles
     *
     * @return array
     */
    public function obtenerCategorias(): array
    {
        return [
            'documental' => 'Documental',
            'demografico' => 'Demográfico',
            'economico' => 'Económico',
            'salud' => 'Salud',
            'educativo' => 'Educativo',
            'vivienda' => 'Vivienda',
            'social' => 'Social',
            'laboral' => 'Laboral',
            'familiar' => 'Familiar',
            'tecnologico' => 'Tecnológico',
            'otro' => 'Otro'
        ];
    }

    /**
     * Obtener estadísticas generales
     *
     * @return array
     */
    public function obtenerEstadisticas(): array
    {
        return [
            'total' => TipoRequerimiento::count(),
            'activos' => TipoRequerimiento::activo()->count(),
            'inactivos' => TipoRequerimiento::where('activo', false)->count(),
            'por_categoria' => $this->contarPorCategoria(),
            'con_archivo' => TipoRequerimiento::activo()->where('permite_archivo', true)->count(),
            'obligatorios' => TipoRequerimiento::activo()->where('obligatorio_default', true)->count()
        ];
    }
}
