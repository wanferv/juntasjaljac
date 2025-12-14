<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudSeguimiento extends Model
{
    use HasFactory;

    protected $table = 'gup_sc_seguimientos';

    protected $fillable = [
        'solicitud_id',
        'usuario_id',
        'estado_anterior_id',
        'estado_nuevo_id',
        'comentario',
        'adjuntos',
        'visible_solicitante'
    ];

    protected $casts = [
        'adjuntos' => 'array',
        'visible_solicitante' => 'boolean'
    ];

    // Relaciones
    public function solicitud()
    {
        return $this->belongsTo(SolicitudComunitaria::class, 'solicitud_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function estadoAnterior()
    {
        return $this->belongsTo(SolicitudEstado::class, 'estado_anterior_id');
    }

    public function estadoNuevo()
    {
        return $this->belongsTo(SolicitudEstado::class, 'estado_nuevo_id');
    }

    // Scopes
    public function scopeVisibles($query)
    {
        return $query->where('visible_solicitante', true);
    }
}
