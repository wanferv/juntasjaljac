<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comuna extends Model
{
    use HasFactory;

    protected $table = 'gen_comunas';
    protected $fillable = ['nombre'];
    public $timestamps = true; // dump shows created_at/updated_at

    public function barrios()
    {
        return $this->hasMany(Barrio::class, 'comuna_id');
    }

    public function ciudadanos()
    {
        return $this->hasMany(Ciudadano::class, 'id_comuna');
    }
}
