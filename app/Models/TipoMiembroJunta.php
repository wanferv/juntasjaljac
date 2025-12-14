<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoMiembroJunta extends Model
{
    protected $table = 'gj_ju_tipos_miembro';
    
    protected $fillable = [
        'name'
    ];

    public $timestamps = false;

    /**
     * Relación con los miembros de juntas
     */
    public function miembros(): HasMany
    {
        return $this->hasMany(Miembro::class, 'id_tipo_miembro');
    }
}
