<?php

namespace App\Services;

use App\Repositories\VotacionRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class VotacionService
{
    protected $votacionRepository;
    protected $blockchainService;

    public function __construct(VotacionRepository $votacionRepository, BlockchainService $blockchainService)
    {
        $this->votacionRepository = $votacionRepository;
        $this->blockchainService = $blockchainService;
    }

    public function getAllVotaciones($filters)
    {
        return $this->votacionRepository->getAll($filters);
    }

    public function createVotacion($data)
    {
        $data['created_by'] = Auth::id();
        $data['estado'] = 'borrador'; // Default
        return $this->votacionRepository->create($data);
    }

    public function votar($votacionId, $opcionId, $token = null)
    {
        $userId = Auth::id();

        // 1. Check if already voted
        if ($this->votacionRepository->haVotado($votacionId, $userId, $token)) {
            throw new \Exception('Ya has participado en esta votación.');
        }

        // 2. Generate Vote Hash (Anonymity + Integrity)
        $voteData = [
            'votacion_id' => $votacionId,
            'opcion_id' => $opcionId,
            'timestamp' => now()->timestamp,
            'nonce' => Str::random(16)
        ];
        
        // In a real scenario, this hash should be signed by the user's private key if possible,
        // but here we simulate the integrity hash.
        $hashVoto = $this->blockchainService->hashVoto($voteData);

        // 3. Register in Blockchain
        $this->blockchainService->createBlock([
            'type' => 'VOTO',
            'votacion_id' => $votacionId,
            'hash_voto' => $hashVoto,
            // We do NOT store the option ID in the blockchain data if we want secrecy, 
            // but for transparency of results, we might need to. 
            // For this example, we store the hash of the vote which includes the option.
            // To verify, one would need to reveal the nonce.
            // OR, we store the option ID encrypted.
            // Let's store it plainly for "transparency" in this simple model.
            'opcion_id' => $opcionId 
        ]);

        // 4. Register in DB
        $this->votacionRepository->registrarVoto($votacionId, $opcionId, $hashVoto);
        $this->votacionRepository->registrarParticipacion($votacionId, $userId, $token);

        return $hashVoto;
    }

    public function getResultados($votacionId)
    {
        return $this->votacionRepository->getResultados($votacionId);
    }
    
    public function getVotacion($id)
    {
        return $this->votacionRepository->find($id);
    }

    public function updateVotacion($id, $data)
    {
        return $this->votacionRepository->update($id, $data);
    }

    public function deleteVotacion($id)
    {
        return $this->votacionRepository->delete($id);
    }

    public function generarBoletin($votacionId)
    {
        $votacion = $this->getVotacion($votacionId);
        $votacion->load('junta.tipoJunta'); // Cargar relación con junta y tipo de junta
        $resultados = $this->getResultados($votacionId);
        $timestamp = now();

        // Obtener el siguiente número de boletín
        $numeroBoletin = \App\Models\Boletin::getNextNumeroForVotacion($votacionId);

        // Preparar datos del boletín
        $boletinData = [
            'type' => 'BOLETIN_PARCIAL',
            'votacion_id' => $votacionId,
            'titulo' => $votacion->titulo,
            'timestamp' => $timestamp->toIso8601String(),
            'resultados' => $resultados->toArray(),
            'total_votos' => $votacion->votos()->count()
        ];

        // Registrar en Blockchain
        $block = $this->blockchainService->createBlock($boletinData);

        // Generar PDF
        $pdf = PDF::loadView('votaciones.pdf.boletin', [
            'votacion' => $votacion,
            'resultados' => $resultados,
            'timestamp' => $timestamp,
            'block_hash' => $block->hash,
            'block_index' => $numeroBoletin,
            'previous_hash' => $block->previous_hash,
            'numero_boletin' => $numeroBoletin,
            'junta' => $votacion->junta // Agregar datos de la junta
        ]);

        // Crear directorio si no existe
        $directory = storage_path('app/public/boletines/' . $votacionId);
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        // Guardar PDF
        $filename = 'boletin_' . $numeroBoletin . '_' . $timestamp->format('Ymd_His') . '.pdf';
        $filepath = $directory . '/' . $filename;
        $pdf->save($filepath);

        // Guardar registro en BD
        $boletin = \App\Models\Boletin::create([
            'votacion_id' => $votacionId,
            'numero_boletin' => $numeroBoletin,
            'titulo' => 'Boletín N° ' . $numeroBoletin . ' - ' . $votacion->titulo,
            'archivo_pdf' => 'boletines/' . $votacionId . '/' . $filename,
            'datos_votacion' => [
                'id' => $votacion->id,
                'titulo' => $votacion->titulo,
                'descripcion' => $votacion->descripcion,
                'estado' => $votacion->estado,
                'fecha_inicio' => $votacion->fecha_inicio,
                'fecha_fin' => $votacion->fecha_fin,
                'junta' => $votacion->junta ? [
                    'id' => $votacion->junta->id,
                    'nombre' => $votacion->junta->name, // Corregido: usar 'name'
                    'tipo' => $votacion->junta->tipoJunta ? $votacion->junta->tipoJunta->nombre : null,
                    'direccion' => $votacion->junta->direccion
                ] : null
            ],
            'resultados' => $resultados->toArray(),
            'total_votos' => $votacion->votos()->count(),
            'hash_blockchain' => $block->hash,
            'fecha_emision' => $timestamp
        ]);

        return [
            'boletin' => $boletin,
            'votacion' => $votacion,
            'resultados' => $resultados,
            'timestamp' => $timestamp,
            'block_hash' => $block->hash,
            'numero_boletin' => $numeroBoletin,
            'previous_hash' => $block->previous_hash,
            'pdf_url' => asset('storage/' . $boletin->archivo_pdf)
        ];
    }

    public function getBoletines($votacionId)
    {
        return \App\Models\Boletin::where('votacion_id', $votacionId)
            ->orderBy('numero_boletin', 'desc')
            ->get()
            ->map(function ($boletin) {
                return [
                    'id' => $boletin->id,
                    'numero_boletin' => $boletin->numero_boletin,
                    'titulo' => $boletin->titulo,
                    'fecha_emision' => $boletin->fecha_emision->format('Y-m-d H:i:s'),
                    'total_votos' => $boletin->total_votos,
                    'hash_blockchain' => $boletin->hash_blockchain,
                    'pdf_url' => asset('storage/' . $boletin->archivo_pdf),
                    'resultados' => $boletin->resultados,
                    'datos_votacion' => $boletin->datos_votacion
                ];
            });
    }

    public function getActiveVotacionesWithResults()
    {
        return $this->votacionRepository->getAll(['estado' => 'activa'])
            ->load('junta.tipoJunta') // Cargar relación con junta y tipo de junta
            ->map(function ($votacion) {
                $resultados = $this->getResultados($votacion->id);
                $votacion->resultados = $resultados;
                $votacion->total_votos = $resultados->sum('votos');
                
                // Agregar datos de la junta si existe
                if ($votacion->junta) {
                    $votacion->junta_info = [
                        'id' => $votacion->junta->id,
                        'nombre' => $votacion->junta->name, // Corregido: usar 'name' en lugar de 'nombre'
                        'tipo' => $votacion->junta->tipoJunta ? $votacion->junta->tipoJunta->nombre : null,
                        'direccion' => $votacion->junta->direccion ?? null
                    ];
                }
                
                return $votacion;
            });
    }
}
