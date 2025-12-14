<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\Auditable;

class Comunidad extends Model
{
    use Auditable;

    protected $table = 'gup_c_comunidades';

    protected $fillable = [
        'name',
        'nit_identificacion',
        'fecha_fundacion',
        'tiene_personeria_juridica',
        'lengua_materna',
        'tradiciones_culturales',
        'sitios_interes_cultural',
        'direccion_sede',
        'correo_contacto',
        'representante',
        'id_tipo_comunidad',
        'latitud',
        'longitud',
    ];

    protected $casts = [
        'fecha_fundacion' => 'date',
        'tiene_personeria_juridica' => 'boolean',
        'latitud' => 'string',
        'longitud' => 'string',
    ];

    /**
     * Relación con tipo de comunidad
     */
    public function tipoComunidad(): BelongsTo
    {
        return $this->belongsTo(TipoComunidad::class, 'id_tipo_comunidad');
    }

    /**
     * Accessor para obtener coordenadas como array
     */
    public function getCoordenadasAttribute()
    {
        return [
            'lat' => floatval($this->latitud),
            'lng' => floatval($this->longitud)
        ];
    }
}
