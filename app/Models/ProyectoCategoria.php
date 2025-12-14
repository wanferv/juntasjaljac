<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProyectoCategoria extends Model
{
    protected $table = 'gup_proyectos_categorias';

    protected $fillable = [
        'nombre',
        'descripcion',
        'icono',
        'color',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean'
    ];

    public function proyectos()
    {
        return $this->belongsToMany(
            ProyectoComunitario::class,
            'gup_proyectos_categorias_pivot',
            'id_categoria',
            'id_proyecto'
        )->withTimestamps();
    }

    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }
}
