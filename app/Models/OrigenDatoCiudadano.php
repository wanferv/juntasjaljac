<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrigenDatoCiudadano extends Model
{
    protected $table = 'gup_dt_origenes_datos_ciudadanos';
    
    public $timestamps = false;
    
    protected $fillable = ['origen'];

    // Relaciones
    public function datosCiudadanos()
    {
        return $this->hasMany(DatosCiudadano::class, 'id_origen_dato');
    }
}
