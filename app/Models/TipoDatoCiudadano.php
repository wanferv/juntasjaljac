<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoDatoCiudadano extends Model
{
    protected $table = 'gup_dt_tipos_datos_ciudadanos';
    
    public $timestamps = false;
    
    protected $fillable = ['name', 'id_categoria', 'aplica_todo_hogar'];

    protected $casts = [
        'aplica_todo_hogar' => 'boolean'
    ];

    // Relaciones
    public function categoria()
    {
        return $this->belongsTo(CategoriaDatoCiudadano::class, 'id_categoria');
    }

    public function datosCiudadanos()
    {
        return $this->hasMany(DatosCiudadano::class, 'id_tipo_dato');
    }

    public function opciones()
    {
        return $this->hasMany(OpcionTipoDatoCiudadano::class, 'id_tipo_dato_ciudadano');
    }
}
