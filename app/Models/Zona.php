<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zona extends Model {
    use HasFactory;
    protected $table = 'gen_zonas';
    protected $fillable = ['nombre'];
    public $timestamps = false;
}
