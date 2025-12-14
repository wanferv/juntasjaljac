<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProyectoComentario extends Model
{
    use SoftDeletes;

    protected $table = 'gup_proyectos_comentarios';

    protected $fillable = [
        'id_proyecto',
        'id_usuario',
        'id_ciudadano',
        'comentario',
        'nombre_publico',
        'email',
        'aprobado',
        'id_comentario_padre'
    ];

    protected $casts = [
        'aprobado' => 'boolean'
    ];

    public function proyecto()
    {
        return $this->belongsTo(ProyectoComunitario::class, 'id_proyecto');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function ciudadano()
    {
        return $this->belongsTo(Ciudadano::class, 'id_ciudadano');
    }

    public function padre()
    {
        return $this->belongsTo(ProyectoComentario::class, 'id_comentario_padre');
    }

    public function respuestas()
    {
        return $this->hasMany(ProyectoComentario::class, 'id_comentario_padre')
            ->where('aprobado', true)
            ->latest();
    }

    public function getNombreAutorAttribute()
    {
        if ($this->usuario) {
            return $this->usuario->name;
        } elseif ($this->ciudadano) {
            return $this->ciudadano->primer_nombre . ' ' . $this->ciudadano->primer_apellido;
        }
        return $this->nombre_publico ?? 'Anónimo';
    }

    public function scopeAprobados($query)
    {
        return $query->where('aprobado', true);
    }

    public function scopePendientes($query)
    {
        return $query->where('aprobado', false);
    }
}
