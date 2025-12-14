<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaRequerimiento extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla en la base de datos
     */
    protected $table = 'gup_o_categorias_requerimientos';

    /**
     * Indica si el modelo debe manejar timestamps
     */
    public $timestamps = false;

    /**
     * Campos asignables masivamente
     */
    protected $fillable = [
        'name'
    ];

    /**
     * Relación con tipos de requerimientos
     */
    public function tiposRequerimientos()
    {
        return $this->hasMany(TipoRequerimiento::class, 'categoria_id', 'id');
    }

    /**
     * Scope para ordenar alfabéticamente
     */
    public function scopeOrdenado($query)
    {
        return $query->orderBy('name', 'asc');
    }

    /**
     * Obtener nombre formateado para UI
     */
    public function getNombreFormateadoAttribute()
    {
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

        return $nombres[$this->name] ?? ucfirst($this->name);
    }
}
