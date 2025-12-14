<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participante extends Model
{
    use HasFactory;

    protected $table = 'gup_vot_participantes';

    protected $fillable = [
        'id_votacion',
        'id_usuario',
        'token_acceso',
        'email_externo',
        'ha_votado',
        'fecha_voto',
    ];

    protected $casts = [
        'ha_votado' => 'boolean',
        'fecha_voto' => 'datetime',
    ];

    public function votacion()
    {
        return $this->belongsTo(Votacion::class, 'id_votacion');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }
}
