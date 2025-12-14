<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlockchainBlock extends Model
{
    use HasFactory;

    protected $table = 'gj_doc_blockchain';

    protected $fillable = [
        'index',
        'timestamp',
        'data',
        'previous_hash',
        'hash',
        'nonce',
    ];

    protected $casts = [
        'data' => 'array',
        'timestamp' => 'datetime',
    ];
}
