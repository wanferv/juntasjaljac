<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProyectoHito extends Model
{
    protected $table = 'gup_proyectos_hitos';

    protected $fillable = [
        'id_proyecto',
        'titulo',
        'descripcion',
        'fecha_prevista',
        'fecha_completada',
        'porcentaje_peso',
        'completado',
        'orden'
    ];

    protected $casts = [
        'fecha_prevista' => 'date',
        'fecha_completada' => 'date',
        'completado' => 'boolean',
        'porcentaje_peso' => 'integer',
        'orden' => 'integer'
    ];

    public function proyecto()
    {
        return $this->belongsTo(ProyectoComunitario::class, 'id_proyecto');
    }
}
