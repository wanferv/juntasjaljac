<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoDato extends Model
{
    protected $table = 'gup_dt_tipos_datos_ciudadanos';
    public $timestamps = false;
    protected $fillable = ['name', 'id_categoria', 'aplica_todo_hogar'];

    public function categoria()
    {
        return $this->belongsTo(CategoriaDato::class, 'id_categoria');
    }

    public function opciones()
    {
        return $this->hasMany(OpcionTipoDato::class, 'id_tipo_dato_ciudadano');
    }
}
