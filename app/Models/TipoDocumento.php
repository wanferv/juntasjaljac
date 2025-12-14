<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoDocumento extends Model
{
    use HasFactory;

    protected $table = 'gj_doc_tipos_documento';
    public $timestamps = false;

    protected $fillable = ['name'];
}
