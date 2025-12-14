<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriaDato extends Model
{
    protected $table = 'gup_dt_categorias_datos_ciudadanos';
    public $timestamps = false;
    protected $fillable = ['name'];

    public function tipos()
    {
        return $this->hasMany(TipoDato::class, 'id_categoria');
    }
}
