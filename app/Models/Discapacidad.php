<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discapacidad extends Model
{
    use HasFactory;

    // Tabla no aparece explícita en dump; se asume 'gen_discapacidades' si existe, ajustar si diferente
    protected $table = 'gen_discapacidades';
    protected $fillable = ['name'];
    public $timestamps = false;

    public function ciudadanos()
    {
        return $this->hasMany(Ciudadano::class, 'id_discapacidad');
    }
}