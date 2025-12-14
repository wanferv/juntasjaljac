<?php

namespace App\Http\Controllers;

use App\Models\Votacion;
use App\Services\VotacionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VotacionWebController extends Controller
{
    protected $votacionService;

    public function __construct(VotacionService $votacionService)
    {
        $this->votacionService = $votacionService;
    }

    public function votar($id)
    {
        $votacion = $this->votacionService->getVotacion($id);
        
        // Verificar si el usuario ya votó
        $userId = Auth::id();
        $yaVoto = \App\Models\Participante::where('id_votacion', $id)
            ->where('id_usuario', $userId)
            ->where('ha_votado', true)
            ->exists();

        return view('votaciones.votar', compact('votacion', 'yaVoto'));
    }

    public function resultados($id)
    {
        $votacion = $this->votacionService->getVotacion($id);
        $resultados = $this->votacionService->getResultados($id);
        $totalVotos = $resultados->sum('votos');

        return view('votaciones.resultados', compact('votacion', 'resultados', 'totalVotos'));
    }

    public function votarPublico($token)
    {
        // Decodificar token para obtener ID de votación
        // El token debe ser: base64_encode("votacion_id:{id}")
        $decoded = base64_decode($token);
        
        if (!str_starts_with($decoded, 'votacion_id:')) {
            abort(404, 'Token inválido');
        }

        $votacionId = str_replace('votacion_id:', '', $decoded);
        $votacion = Votacion::with('opciones')->findOrFail($votacionId);

        // Verificar que sea pública
        if ($votacion->tipo !== 'publica') {
            abort(403, 'Esta votación no es pública');
        }

        return view('votaciones.publico', compact('votacion'));
    }

    public function dashboardPublico()
    {
        return view('votaciones.publico.dashboard');
    }

    public function boletinesPublicos($id)
    {
        $votacion = $this->votacionService->getVotacion($id);
        $votacion->load('junta'); // Cargar relación con junta
        $votacion->votos_count = $votacion->votos()->count(); // Agregar conteo de votos
        return view('votaciones.publico.boletines', compact('votacion'));
    }
}
