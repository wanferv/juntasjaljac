<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory;

    protected $table = 'gen_departamentos';
    protected $primaryKey = 'id';
    public $incrementing = false; // NOT AUTO_INCREMENT
    protected $keyType = 'int';
    public $timestamps = false; // No timestamps

    // Columnas: id, nombre, id_pais, codigo-iso
    protected $fillable = [
        'id',
        'nombre',
        'id_pais',
        'codigo-iso'
    ];

    // Relaciones
    public function pais()
    {
        return $this->belongsTo(Pais::class, 'id_pais');
    }

    public function ciudades()
    {
        return $this->hasMany(Ciudad::class, 'id_departamento', 'id');
    }

    public function ciudadanos()
    {
        return $this->hasMany(Ciudadano::class, 'id_departamento', 'id');
    }

    // Scopes
    public function scopePorPais($query, $paisId)
    {
        return $query->where('id_pais', $paisId);
    }
}