<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoCivil extends Model
{
    use HasFactory;

    protected $table = 'gen_estados_civiles';
    protected $fillable = ['estado_civil'];
    public $timestamps = false;

    public function ciudadanos()
    {
        return $this->hasMany(Ciudadano::class, 'id_estado_civil');
    }
}