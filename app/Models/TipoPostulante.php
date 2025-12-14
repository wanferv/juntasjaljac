<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoPostulante extends Model
{
    protected $table = 'gup_o_tipo_postulante';

    protected $fillable = [
        'name'
    ];

    public $timestamps = false;

    /**
     * Relación con postulaciones
     */
    public function postulaciones(): HasMany
    {
        return $this->hasMany(PostulacionOferta::class, 'id_tipo_postulante');
    }

    /**
     * Constantes para tipos
     */
    const CIUDADANO = 1;
    const COMUNIDAD = 2;
}