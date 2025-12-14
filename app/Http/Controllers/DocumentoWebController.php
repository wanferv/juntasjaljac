<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoDocumento;
use App\Models\Junta; // Assuming this model exists

class DocumentoWebController extends Controller
{
    public function index()
    {
        $tiposDocumento = TipoDocumento::all();
        // Assuming we have a way to get Juntas, maybe all or filtered by user permissions
        // For now, let's assume we pass all juntas for the select
        $juntas = Junta::all(); 
        
        return view('documentos.index', compact('tiposDocumento', 'juntas'));
    }
}
