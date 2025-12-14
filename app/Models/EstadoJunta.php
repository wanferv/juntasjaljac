<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class EstadoJunta extends Model
{
    use HasFactory, Auditable;

    protected $table = 'gj_ju_estado_juntas';

    protected $fillable = [
        'name',
    ];

    /**
     * Relación: Un estado tiene muchas juntas
     */
    public function juntas()
    {
        return $this->hasMany(Junta::class, 'id_estado_junta');
    }

    /**
     * Scope para búsqueda por nombre
     */
    public function scopeBuscar($query, $search)
    {
        return $query->where('name', 'LIKE', "%{$search}%");
    }

    /**
     * Scope para filtrar activas
     */
    public function scopeActiva($query)
    {
        return $query->where('name', 'Activa');
    }
}
