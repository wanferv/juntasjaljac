<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrupoEtnico extends Model
{
    use HasFactory;

    protected $table = 'gen_etnias';
    protected $fillable = ['name'];
    public $timestamps = false;

    public function ciudadanos()
    {
        return $this->hasMany(Ciudadano::class, 'id_grupo_etnico');
    }
}