<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriaDatoCiudadano extends Model
{
    protected $table = 'gup_dt_categorias_datos_ciudadanos';
    
    public $timestamps = false;
    
    protected $fillable = ['name'];

    // Relaciones
    public function tiposDatos()
    {
        return $this->hasMany(TipoDatoCiudadano::class, 'id_categoria');
    }

    public function datosCiudadanos()
    {
        return $this->hasMany(DatosCiudadano::class, 'id_categoria_dato');
    }
}
