<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoEntidadOfertante extends Model
{
    protected $table = 'gup_o_tipos_entidades_ofertantes';

    protected $fillable = [
        'tipo'
    ];

    public $timestamps = false;

    /**
     * Relación con entidades ofertantes
     */
    public function entidades(): HasMany
    {
        return $this->hasMany(EntidadOfertante::class, 'id_tipo_entidad');
    }
}