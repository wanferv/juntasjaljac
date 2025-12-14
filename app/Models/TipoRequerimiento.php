<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class TipoRequerimiento extends Model
{
    use HasFactory, Auditable;

    /**
     * Nombre de la tabla en la base de datos
     */
    protected $table = 'gup_o_tipos_requerimientos';

    /**
     * Campos asignables masivamente
     */
    protected $fillable = [
        'categoria_id',
        'name',
        'descripcion',
        'obligatorio_default',
        'permite_archivo',
        'formato_aceptado',
        'activo',
        // Campos de validación automática
        'es_automatizable',
        'campo_validar',
        'operador_validacion',
        'valor_esperado',
        'valor_minimo',
        'valor_maximo'
    ];

    /**
     * Campos que deben ser tratados como booleanos
     */
    protected $casts = [
        'categoria_id' => 'integer',
        'obligatorio_default' => 'boolean',
        'permite_archivo' => 'boolean',
        'activo' => 'boolean',
        'es_automatizable' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Atributos que deben agregarse al array del modelo
     */
    protected $appends = [
        'categoria_nombre',
        'categoria_badge'
    ];

    /**
     * Valores por defecto para nuevos registros
     */
    protected $attributes = [
        'obligatorio_default' => false,
        'permite_archivo' => true,
        'formato_aceptado' => 'pdf,jpg,png,jpeg',
        'activo' => true,
        'es_automatizable' => false
    ];

    /**
     * Scope para filtrar por activos
     */
    public function scopeActivo($query)
    {
        return $query->where('gup_o_tipos_requerimientos.activo', true);
    }

    /**
     * Scope para filtrar por categoría (usando categoria_id)
     */
    public function scopeCategoria($query, $categoriaId)
    {
        return $query->where('gup_o_tipos_requerimientos.categoria_id', $categoriaId);
    }

    /**
     * Scope para filtrar por nombre de categoría
     */
    public function scopeCategoriaNombre($query, $categoriaNombre)
    {
        return $query->whereHas('categoria', function ($q) use ($categoriaNombre) {
            $q->where('name', $categoriaNombre);
        });
    }

    /**
     * Scope para búsqueda por nombre o descripción
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where(function ($q) use ($termino) {
            $q->where('gup_o_tipos_requerimientos.name', 'LIKE', "%{$termino}%")
              ->orWhere('gup_o_tipos_requerimientos.descripcion', 'LIKE', "%{$termino}%");
        });
    }

    /**
     * Relación con categoría de requerimiento (muchos a uno)
     */
    public function categoria()
    {
        return $this->belongsTo(CategoriaRequerimiento::class, 'categoria_id', 'id');
    }

    /**
     * Relación con ofertas (muchos a muchos a través de tabla pivot)
     */
    public function ofertas()
    {
        return $this->belongsToMany(
            Oferta::class,
            'gup_o_oferta_requerimientos',
            'id_tipo_requerimiento',
            'id_oferta'
        )->withPivot(['obligatorio', 'valor_minimo', 'valor_maximo', 'valor_esperado', 'instrucciones', 'orden', 'activo'])
          ->withTimestamps();
    }

    /**
     * Obtener badge de categoría para UI
     */
    public function getCategoriaBadgeAttribute()
    {
        if (!$this->categoria) {
            return 'bg-secondary text-white';
        }

        $badges = [
            'documental' => 'bg-primary',      // Azul
            'demografico' => 'bg-info',        // Cyan claro
            'economico' => 'bg-success',       // Verde
            'salud' => 'bg-danger',            // Rojo
            'educativo' => 'bg-warning text-dark',  // Amarillo con texto oscuro
            'vivienda' => 'bg-purple text-white',   // Morado
            'social' => 'bg-indigo text-white',     // Índigo
            'laboral' => 'bg-teal text-white',      // Teal
            'familiar' => 'bg-pink text-white',     // Rosa
            'tecnologico' => 'bg-cyan text-white',  // Cyan
            'otro' => 'bg-secondary text-white'     // Gris
        ];

        return $badges[$this->categoria->name] ?? 'bg-secondary text-white';
    }

    /**
     * Obtener nombre legible de categoría
     */
    public function getCategoriaNombreAttribute()
    {
        if (!$this->categoria) {
            return 'N/A';
        }

        $nombres = [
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

        return $nombres[$this->categoria->name] ?? ucfirst($this->categoria->name);
    }
}
