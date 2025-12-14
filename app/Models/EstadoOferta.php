<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoOferta extends Model
{
    protected $table = 'gup_o_estados_ofertas';

    protected $fillable = [
        'name',
        'descripcion'
    ];

    public $timestamps = false;

    /**
     * Relación con ofertas
     */
    public function ofertas(): HasMany
    {
        return $this->hasMany(Oferta::class, 'id_estado');
    }

    /**
     * Constantes para estados comunes
     */
    const ACTIVO = 1;
    const INACTIVO = 2;
    const FINALIZADO = 3;
    const SUSPENDIDO = 4;
    const ELIMINADO = 5;
}