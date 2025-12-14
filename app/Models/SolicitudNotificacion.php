<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudNotificacion extends Model
{
    use HasFactory;

    protected $table = 'gup_sc_notificaciones';

    protected $fillable = [
        'solicitud_id',
        'ciudadano_id',
        'tipo',
        'titulo',
        'mensaje',
        'leida',
        'fecha_lectura'
    ];

    protected $casts = [
        'leida' => 'boolean',
        'fecha_lectura' => 'datetime'
    ];

    // Relaciones
    public function solicitud()
    {
        return $this->belongsTo(SolicitudComunitaria::class, 'solicitud_id');
    }

    public function ciudadano()
    {
        return $this->belongsTo(Ciudadano::class, 'ciudadano_id');
    }

    // Scopes
    public function scopeNoLeidas($query)
    {
        return $query->where('leida', false);
    }

    public function scopePorCiudadano($query, $ciudadanoId)
    {
        return $query->where('ciudadano_id', $ciudadanoId);
    }

    // Métodos
    public function marcarComoLeida()
    {
        $this->update([
            'leida' => true,
            'fecha_lectura' => now()
        ]);
    }
}
