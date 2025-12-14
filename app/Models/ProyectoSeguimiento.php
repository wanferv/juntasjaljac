<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProyectoSeguimiento extends Model
{
    protected $table = 'gup_proyectos_seguimiento';

    public $timestamps = false;

    protected $fillable = [
        'id_proyecto',
        'tipo_evento',
        'descripcion',
        'estado_anterior',
        'estado_nuevo',
        'avance_anterior',
        'avance_nuevo',
        'realizado_por',
        'datos_adicionales',
        'created_at'
    ];

    protected $casts = [
        'datos_adicionales' => 'array',
        'created_at' => 'datetime'
    ];

    public function proyecto()
    {
        return $this->belongsTo(ProyectoComunitario::class, 'id_proyecto');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'realizado_por');
    }
}
