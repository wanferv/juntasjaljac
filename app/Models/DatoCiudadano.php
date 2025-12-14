<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo para datos socioeconómicos y demográficos de ciudadanos
 */
class DatoCiudadano extends Model
{
    protected $table = 'gup_dt_datos_ciudadanos';

    protected $fillable = [
        'id_ciudadano',
        'id_categoria_dato',
        'id_tipo_dato',
        'id_origen_dato',
        'file_evidencia',
        'id_estado_dato',
        'valor_opcion',
    ];

    /**
     * Relación con el ciudadano
     */
    public function ciudadano(): BelongsTo
    {
        return $this->belongsTo(Ciudadano::class, 'id_ciudadano');
    }

    /**
     * Relación con la categoría del dato
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaDatoCiudadano::class, 'id_categoria_dato');
    }

    /**
     * Relación con el tipo de dato
     */
    public function tipoDato(): BelongsTo
    {
        return $this->belongsTo(TipoDatoCiudadano::class, 'id_tipo_dato');
    }

    /**
     * Relación con la opción seleccionada
     */
    public function opcion(): BelongsTo
    {
        return $this->belongsTo(OpcionTipoDatoCiudadano::class, 'valor_opcion');
    }

    /**
     * Relación con el origen del dato
     */
    public function origen(): BelongsTo
    {
        return $this->belongsTo(OrigenDatoCiudadano::class, 'id_origen_dato');
    }

    /**
     * Relación con el estado del dato
     */
    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoDatoCiudadano::class, 'id_estado_dato');
    }
}
