<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class OfertaRequerimiento extends Model
{
    use Auditable;

    protected $table = 'gup_o_oferta_requerimientos';

    protected $fillable = [
        'id_oferta',
        'id_tipo_requerimiento',
        'obligatorio',
        'valor_minimo',
        'valor_maximo',
        'valor_esperado',
        'instrucciones',
        'orden',
        'activo'
    ];

    protected $casts = [
        'obligatorio' => 'boolean',
        'activo' => 'boolean',
        'orden' => 'integer'
    ];

    public $timestamps = false;

    /**
     * Relación con Oferta
     */
    public function oferta()
    {
        return $this->belongsTo(Oferta::class, 'id_oferta', 'id');
    }

    /**
     * Relación con Tipo de Requerimiento
     */
    public function tipoRequerimiento()
    {
        return $this->belongsTo(TipoRequerimiento::class, 'id_tipo_requerimiento', 'id');
    }

    /**
     * Scope para obtener solo requerimientos activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', 1);
    }

    /**
     * Scope para obtener solo requerimientos obligatorios
     */
    public function scopeObligatorios($query)
    {
        return $query->where('obligatorio', 1);
    }

    /**
     * Scope para ordenar por el campo orden
     */
    public function scopeOrdenado($query)
    {
        return $query->orderBy('orden', 'asc');
    }
}
