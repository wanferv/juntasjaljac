<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ocupacion extends Model
{
    use HasFactory;

    protected $table = 'gen_ocupaciones';
    protected $fillable = ['nombre'];

    public function ciudadanos()
    {
        return $this->hasMany(Ciudadano::class, 'ocupacion_id');
    }
}