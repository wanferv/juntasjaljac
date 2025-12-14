<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Cargo extends Model
{
    use Auditable;
    
    protected $table = 'gup_cargos';
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'nivel_jerarquico',
        'es_obligatorio',
        'activo'
    ];
    
    protected $casts = [
        'es_obligatorio' => 'boolean',
        'activo' => 'boolean',
        'nivel_jerarquico' => 'integer'
    ];
    
    /**
     * Relación con dignatarios
     */
    public function dignatarios()
    {
        return $this->hasMany(Dignatario::class, 'id_cargo');
    }
    
    /**
     * Scope para cargos activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
    
    /**
     * Scope para ordenar por jerarquía
     */
    public function scopeOrdenadoPorJerarquia($query)
    {
        return $query->orderBy('nivel_jerarquico', 'asc');
    }
    
    /**
     * Scope para cargos obligatorios
     */
    public function scopeObligatorios($query)
    {
        return $query->where('es_obligatorio', true);
    }
}
