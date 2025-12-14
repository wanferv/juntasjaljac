<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoMiembro extends Model
{
    protected $table = 'gup_h_tipos_miembros';
    
    protected $fillable = [
        'name'
    ];

    public $timestamps = false;

    /**
     * Relación con los miembros de hogar
     */
    public function miembrosHogar(): HasMany
    {
        return $this->hasMany(MiembroHogar::class, 'id_tipo_miembro');
    }
}