<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProyectoCalificacion extends Model
{
    protected $table = 'gup_proyectos_calificaciones';

    protected $fillable = [
        'id_proyecto',
        'id_usuario',
        'id_ciudadano',
        'calificacion',
        'comentario_breve',
        'ip_address'
    ];

    protected $casts = [
        'calificacion' => 'integer'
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
}
