<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Corregimiento extends Model {
    use HasFactory;
    protected $table = 'gen_corregimientos';
    protected $fillable = ['nombre','id_ciudad'];
    public $timestamps = false;

    public function ciudad(){ return $this->belongsTo(Ciudad::class,'id_ciudad','id_ciudad'); }
    public function veredas(){ return $this->hasMany(Vereda::class,'id_corregimiento'); }
}
