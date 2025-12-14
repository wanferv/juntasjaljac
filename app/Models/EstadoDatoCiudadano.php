<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoDatoCiudadano extends Model
{
    protected $table = 'gup_dt_estado_datos_ciudadanos';
    
    public $timestamps = false;
    
    protected $fillable = ['name'];

    // Relaciones
    public function datosCiudadanos()
    {
        return $this->hasMany(DatosCiudadano::class, 'id_estado_dato');
    }
}
