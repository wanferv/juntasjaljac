<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vereda extends Model {
    use HasFactory;
    protected $table = 'gen_veredas';
    protected $fillable = ['nombre','id_corregimiento'];
    public $timestamps = false;

    public function corregimiento(){ return $this->belongsTo(Corregimiento::class,'id_corregimiento'); }
}
