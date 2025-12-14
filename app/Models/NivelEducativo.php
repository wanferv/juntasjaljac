<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NivelEducativo extends Model
{
    use HasFactory;

    protected $table = 'gen_niveles_educativos';
    protected $fillable = ['name'];
    public $timestamps = false;

    public function ciudadanos()
    {
        return $this->hasMany(Ciudadano::class, 'id_nivel_educativo');
    }
}