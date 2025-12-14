<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoDocumento extends Model
{
    use HasFactory;

    protected $table = 'gj_doc_estados_documentos';
    public $timestamps = false;

    protected $fillable = ['name'];
}
