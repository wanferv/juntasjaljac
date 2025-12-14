<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoCiudadano extends Model
{
    use HasFactory;

    protected $table = 'gen_estados_ciudadanos';

    protected $fillable = [
        'name'
    ];
}
