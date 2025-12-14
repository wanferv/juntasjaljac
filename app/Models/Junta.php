<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Junta extends Model
{
    use HasFactory, Auditable;

    protected $table = 'gj_ju_juntas';

    protected $fillable = [
        'name',
        'id_tipo_junta',
        'direccion',
        'id_ciudad',
        'id_comuna',
        'id_barrio',
        'id_vereda',
        'id_corregimiento',
        'id_zona',
        'id_localidad',
        'id_estado_junta',
        'lat',
        'log',
    ];

    protected $casts = [
        'id_tipo_junta' => 'integer',
        'id_ciudad' => 'integer',
        'id_comuna' => 'integer',
        'id_barrio' => 'integer',
        'id_vereda' => 'integer',
        'id_corregimiento' => 'integer',
        'id_zona' => 'integer',
        'id_localidad' => 'integer',
        'id_estado_junta' => 'integer',
    ];

    /**
     * Relación: Una junta pertenece a un tipo de junta
     */
    public function tipoJunta()
    {
        return $this->belongsTo(TipoJunta::class, 'id_tipo_junta');
    }

    /**
     * Relación: Una junta pertenece a un estado
     */
    public function estado()
    {
        return $this->belongsTo(EstadoJunta::class, 'id_estado_junta');
    }

    /**
     * Relación: Una junta pertenece a una ciudad
     */
    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class, 'id_ciudad', 'id_ciudad');
    }

    /**
     * Relación: Una junta pertenece a una comuna
     */
    public function comuna()
    {
        return $this->belongsTo(Comuna::class, 'id_comuna', 'id');
    }

    /**
     * Relación: Una junta pertenece a un barrio
     */
    public function barrio()
    {
        return $this->belongsTo(Barrio::class, 'id_barrio', 'id');
    }

    /**
     * Relación: Una junta pertenece a una vereda
     */
    public function vereda()
    {
        return $this->belongsTo(Vereda::class, 'id_vereda', 'id');
    }

    /**
     * Relación: Una junta pertenece a un corregimiento
     */
    public function corregimiento()
    {
        return $this->belongsTo(Corregimiento::class, 'id_corregimiento', 'id');
    }

    /**
     * Relación: Una junta pertenece a una zona
     */
    public function zona()
    {
        return $this->belongsTo(Zona::class, 'id_zona', 'id');
    }

    /**
     * Relación: Una junta pertenece a una localidad
     */
    public function localidad()
    {
        return $this->belongsTo(Localidad::class, 'id_localidad');
    }

    /**
     * Scope para búsqueda general
     */
    public function scopeBuscar($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('direccion', 'LIKE', "%{$search}%")
              ->orWhereHas('tipoJunta', function ($q2) use ($search) {
                  $q2->where('name', 'LIKE', "%{$search}%");
              })
              ->orWhereHas('localidad', function ($q2) use ($search) {
                  $q2->where('name', 'LIKE', "%{$search}%");
              });
        });
    }

    /**
     * Scope para filtrar por tipo de junta
     */
    public function scopePorTipo($query, $idTipo)
    {
        return $query->where('id_tipo_junta', $idTipo);
    }

    /**
     * Scope para filtrar por estado
     */
    public function scopePorEstado($query, $idEstado)
    {
        return $query->where('id_estado_junta', $idEstado);
    }

    /**
     * Scope para filtrar solo activas
     */
    public function scopeActivas($query)
    {
        return $query->whereHas('estado', function ($q) {
            $q->where('name', 'Activa');
        });
    }

    /**
     * Scope para filtrar por ciudad
     */
    public function scopePorCiudad($query, $idCiudad)
    {
        return $query->where('id_ciudad', $idCiudad);
    }

    /**
     * Scope para filtrar por localidad
     */
    public function scopePorLocalidad($query, $idLocalidad)
    {
        return $query->where('id_localidad', $idLocalidad);
    }
}
