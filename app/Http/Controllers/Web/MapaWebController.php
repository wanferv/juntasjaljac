<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class MapaWebController extends Controller
{
    /**
     * Mostrar la vista del mapa
     */
    public function index(): View
    {
        return view('mapa.index');
    }
}
