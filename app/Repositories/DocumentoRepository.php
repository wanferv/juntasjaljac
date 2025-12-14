<?php

namespace App\Repositories;

use App\Models\Documento;

class DocumentoRepository
{
    public function getAll($filters = [], $perPage = 10)
    {
        $query = Documento::with(['tipoDocumento', 'estadoDocumento', 'junta', 'usuario'])
            ->withCount('firmas');

        if (isset($filters['junta_id']) && $filters['junta_id']) {
            $query->where('id_junta', $filters['junta_id']);
        }

        if (isset($filters['search']) && $filters['search']) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (isset($filters['tipo_id']) && $filters['tipo_id']) {
            $query->where('id_tipo_documento', $filters['tipo_id']);
        }

        if (isset($filters['estado_id']) && $filters['estado_id']) {
            $query->where('id_estado_documento', $filters['estado_id']);
        }

        if (isset($filters['fecha_inicio']) && $filters['fecha_inicio']) {
            $query->whereDate('created_at', '>=', $filters['fecha_inicio']);
        }

        if (isset($filters['fecha_fin']) && $filters['fecha_fin']) {
            $query->whereDate('created_at', '<=', $filters['fecha_fin']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function create(array $data)
    {
        return Documento::create($data);
    }

    public function find($id)
    {
        return Documento::findOrFail($id);
    }
    
    public function update($id, array $data)
    {
        $documento = $this->find($id);
        $documento->update($data);
        return $documento;
    }

    public function delete($id)
    {
        $documento = $this->find($id);
        return $documento->delete();
    }
}
