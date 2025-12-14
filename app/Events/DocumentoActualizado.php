<?php

namespace App\Events;

use App\Models\Documento;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DocumentoActualizado
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $documento;

    public function __construct(Documento $documento)
    {
        $this->documento = $documento;
    }
}
