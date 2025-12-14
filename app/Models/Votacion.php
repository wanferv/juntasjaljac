<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Votacion extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $table = 'gup_vot_votaciones';

    protected $fillable = [
        'titulo',
        'descripcion',
        'tipo',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'id_junta',
        'created_by',
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
    ];

    public function opciones()
    {
        return $this->hasMany(Opcion::class, 'id_votacion');
    }

    public function votos()
    {
        return $this->hasMany(Voto::class, 'id_votacion');
    }

    public function participantes()
    {
        return $this->hasMany(Participante::class, 'id_votacion');
    }

    public function junta()
    {
        return $this->belongsTo(Junta::class, 'id_junta');
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function boletines()
    {
        return $this->hasMany(Boletin::class, 'votacion_id')->orderBy('numero_boletin', 'desc');
    }
}
