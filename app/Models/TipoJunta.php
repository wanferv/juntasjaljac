<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class TipoJunta extends Model
{
    use HasFactory, Auditable;

    protected $table = 'gj_ju_tipos_juntas';

    protected $fillable = [
        'name',
    ];

    /**
     * Relación: Una tipo de junta tiene muchas juntas
     */
    public function juntas()
    {
        return $this->hasMany(Junta::class, 'id_tipo_junta');
    }

    /**
     * Scope para búsqueda por nombre
     */
    public function scopeBuscar($query, $search)
    {
        return $query->where('name', 'LIKE', "%{$search}%");
    }
}
