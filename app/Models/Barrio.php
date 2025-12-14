<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barrio extends Model
{
    use HasFactory;

    protected $table = 'gen_barrios';
    protected $fillable = ['nombre', 'id_ciudad', 'comuna_id'];

    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class, 'id_ciudad', 'id_ciudad');
    }

    public function comuna()
    {
        return $this->belongsTo(Comuna::class, 'comuna_id');
    }

    public function ciudadanos()
    {
        // En gup_ciudadanos la columna es id_barrio (según dump) no barrio_id
        return $this->hasMany(Ciudadano::class, 'id_barrio');
    }
}