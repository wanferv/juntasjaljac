<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ciudad extends Model
{
    use HasFactory;

    // Tabla real según dump: gen_ciudades
    protected $table = 'gen_ciudades';
    protected $primaryKey = 'id_ciudad';
    public $incrementing = false; // int NOT NULL (sin AUTO_INCREMENT en dump)
    protected $keyType = 'int';

    // Columnas: id_ciudad, nombre_ciudad, id_departamento, codigo_iso, codigo_ciudad, id_pais
    protected $fillable = [
        'id_ciudad',
        'nombre_ciudad',
        'id_departamento',
        'codigo_iso',
        'codigo_ciudad',
        'id_pais'
    ];

    public $timestamps = false; // No created_at / updated_at

    // Relaciones
    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'id_departamento', 'id');
    }

    public function pais()
    {
        return $this->belongsTo(Pais::class, 'id_pais');
    }

    public function barrios()
    {
        return $this->hasMany(Barrio::class, 'id_ciudad', 'id_ciudad');
    }

    public function ciudadanos()
    {
        return $this->hasMany(Ciudadano::class, 'id_ciudad_reside', 'id_ciudad');
    }

    // Accessors para compatibilidad con queries que usan 'id' y 'nombre'
    public function getIdAttribute()
    {
        return $this->id_ciudad;
    }

    public function getNombreAttribute()
    {
        return $this->nombre_ciudad;
    }

    // Scopes útiles
    public function scopePorDepartamento($query, $departamentoId)
    {
        return $query->where('id_departamento', $departamentoId);
    }

    public function scopePorPais($query, $paisId)
    {
        return $query->where('id_pais', $paisId);
    }
}