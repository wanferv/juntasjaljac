<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pais extends Model
{
    use HasFactory;

    protected $table = 'gen_paises';
    protected $fillable = ['nombre']; // Solo 'nombre' en dump

    // Relaciones
    public function departamentos()
    {
        return $this->hasMany(Departamento::class, 'id_pais');
    }

    public function ciudades()
    {
        return $this->hasMany(Ciudad::class, 'id_pais');
    }

    public function ciudadanos()
    {
        return $this->hasMany(Ciudadano::class, 'pais_residencia_id');
    }
}