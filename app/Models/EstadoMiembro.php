<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoMiembro extends Model
{
    protected $table = 'gj_ju_estados_miembro';
    protected $fillable = ['name', 'descripcion', 'color']; // Assuming common fields
    public $timestamps = false; // Usually catalog tables don't have timestamps, but I'll check if I can.
}
