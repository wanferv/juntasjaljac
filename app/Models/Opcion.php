<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Opcion extends Model
{
    use HasFactory;

    protected $table = 'gup_vot_opciones';

    protected $fillable = [
        'id_votacion',
        'nombre',
        'descripcion',
        'imagen',
    ];

    public function votacion()
    {
        return $this->belongsTo(Votacion::class, 'id_votacion');
    }

    public function votos()
    {
        return $this->hasMany(Voto::class, 'id_opcion');
    }
}
