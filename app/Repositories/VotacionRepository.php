<?php

namespace App\Repositories;

use App\Models\Votacion;
use App\Models\Voto;
use App\Models\Participante;
use Illuminate\Support\Facades\DB;

class VotacionRepository
{
    public function getAll($filters = [], $perPage = 10)
    {
        $query = Votacion::with(['opciones', 'junta', 'creador'])
            ->withCount('votos');

        if (isset($filters['junta_id']) && $filters['junta_id']) {
            $query->where('id_junta', $filters['junta_id']);
        }

        if (isset($filters['search']) && $filters['search']) {
            $query->where('titulo', 'like', '%' . $filters['search'] . '%');
        }

        if (isset($filters['estado']) && $filters['estado']) {
            $query->where('estado', $filters['estado']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $votacion = Votacion::create($data);
            
            if (isset($data['opciones']) && is_array($data['opciones'])) {
                foreach ($data['opciones'] as $opcionData) {
                    $votacion->opciones()->create($opcionData);
                }
            }
            
            return $votacion;
        });
    }

    public function find($id)
    {
        return Votacion::with(['opciones', 'junta', 'creador'])->findOrFail($id);
    }

    public function update($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $votacion = $this->find($id);
            $votacion->update($data);
            return $votacion->fresh(['opciones', 'junta', 'creador']);
        });
    }

    public function delete($id)
    {
        return DB::transaction(function () use ($id) {
            $votacion = $this->find($id);
            
            // Delete related opciones
            $votacion->opciones()->delete();
            
            // Delete the votacion
            return $votacion->delete();
        });
    }

    public function registrarVoto($votacionId, $opcionId, $hashVoto)
    {
        return Voto::create([
            'id_votacion' => $votacionId,
            'id_opcion' => $opcionId,
            'hash_voto' => $hashVoto,
            'fecha_voto' => now(),
        ]);
    }

    public function registrarParticipacion($votacionId, $userId = null, $token = null)
    {
        $query = Participante::where('id_votacion', $votacionId);
        
        if ($userId) {
            $query->where('id_usuario', $userId);
        } elseif ($token) {
            $query->where('token_acceso', $token);
        }

        $participante = $query->first();

        if ($participante) {
            $participante->update([
                'ha_votado' => true,
                'fecha_voto' => now()
            ]);
        } else {
            // If not pre-registered, create record (for public voting maybe?)
            Participante::create([
                'id_votacion' => $votacionId,
                'id_usuario' => $userId,
                'token_acceso' => $token,
                'ha_votado' => true,
                'fecha_voto' => now()
            ]);
        }
    }

    public function haVotado($votacionId, $userId = null, $token = null)
    {
        $query = Participante::where('id_votacion', $votacionId)
            ->where('ha_votado', true);

        if ($userId) {
            $query->where('id_usuario', $userId);
        } elseif ($token) {
            $query->where('token_acceso', $token);
        } else {
            return false;
        }

        return $query->exists();
    }
    
    public function getResultados($votacionId)
    {
        $votacion = $this->find($votacionId);
        
        $resultados = $votacion->opciones->map(function ($opcion) {
            return [
                'id' => $opcion->id,
                'nombre' => $opcion->nombre,
                'votos' => $opcion->votos()->count()
            ];
        });
        
        return $resultados;
    }
}
