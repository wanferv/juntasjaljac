<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voto extends Model
{
    use HasFactory;

    protected $table = 'gup_vot_votos';

    protected $fillable = [
        'id_votacion',
        'id_opcion',
        'hash_voto',
        'fecha_voto',
    ];

    protected $casts = [
        'fecha_voto' => 'datetime',
    ];

    public function votacion()
    {
        return $this->belongsTo(Votacion::class, 'id_votacion');
    }

    public function opcion()
    {
        return $this->belongsTo(Opcion::class, 'id_opcion');
    }
}
