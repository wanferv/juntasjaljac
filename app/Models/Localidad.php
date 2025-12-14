<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Localidad extends Model
{
    use HasFactory, Auditable;

    protected $table = 'gj_ju_localidades';

    protected $fillable = [
        'name',
        'id_ciudad',
    ];

    /**
     * Relación: Una localidad pertenece a una ciudad
     */
    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class, 'id_ciudad', 'id_ciudad');
    }

    /**
     * Relación: Una localidad tiene muchas juntas
     */
    public function juntas()
    {
        return $this->hasMany(Junta::class, 'id_localidad');
    }

    /**
     * Scope para búsqueda por nombre
     */
    public function scopeBuscar($query, $search)
    {
        return $query->where('name', 'LIKE', "%{$search}%");
    }

    /**
     * Scope para filtrar por ciudad
     */
    public function scopePorCiudad($query, $idCiudad)
    {
        return $query->where('id_ciudad', $idCiudad);
    }
}
