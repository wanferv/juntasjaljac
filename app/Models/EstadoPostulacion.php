<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoPostulacion extends Model
{
    protected $table = 'gup_o_estados_postulacion';

    protected $fillable = [
        'name',
        'descripcion'
    ];

    public $timestamps = false;

    /**
     * Relación con postulaciones
     */
    public function postulaciones(): HasMany
    {
        return $this->hasMany(PostulacionOferta::class, 'id_estado');
    }

    /**
     * Constantes para estados
     */
    const POSTULADO = 1;
    const EN_REVISION = 2;
    const ACEPTADO = 3;
    const RECHAZADO = 4;
    const DESISTIDO = 5;
}