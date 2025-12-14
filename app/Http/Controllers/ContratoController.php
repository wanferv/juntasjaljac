<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoContrato;

class ContratoController extends Controller
{
    public function index()
    {
        $tiposContrato = TipoContrato::where('activo', true)->get();
        
        return view('contratos.index', compact('tiposContrato'));
    }
}
