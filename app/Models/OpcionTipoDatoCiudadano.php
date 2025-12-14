<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpcionTipoDatoCiudadano extends Model
{
    protected $table = 'gup_dt_opciones_tipos_datos_ciudadanos';
    
    public $timestamps = false;
    
    protected $fillable = [
        'id_tipo_dato_ciudadano',
        'name_opcion',
        'ponderacion'
    ];

    protected $casts = [
        'ponderacion' => 'integer'
    ];

    // Relaciones
    public function tipoDato()
    {
        return $this->belongsTo(TipoDatoCiudadano::class, 'id_tipo_dato_ciudadano');
    }
}
