<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genero extends Model
{
    use HasFactory;

    protected $table = 'gen_generos';
    protected $fillable = ['nombre'];

    public function ciudadanos()
    {
        return $this->hasMany(Ciudadano::class, 'genero_id');
    }
}