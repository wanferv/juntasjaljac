<?php

namespace App\Events;

use App\Models\PostulacionOferta;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PostulacionCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $postulacion;

    public function __construct(PostulacionOferta $postulacion)
    {
        $this->postulacion = $postulacion;
    }
}
