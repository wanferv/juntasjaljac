<?php

namespace App\Services;

use App\Models\Junta;
use Illuminate\Support\Facades\Storage;
use Exception;

class MapaService
{
    /**
     * Obtener datos geográficos de Juntas (JAC y JAL)
     */
    public function obtenerJuntasGeo()
    {
        // Obtener todas las juntas con coordenadas válidas
        $juntas = Junta::with(['tipoJunta:id,name', 'estado:id,name'])
            ->whereNotNull('lat')
            ->whereNotNull('log')
            ->get();

        $jac = $juntas->where('id_tipo_junta', 2)->values();
        $jal = $juntas->where('id_tipo_junta', 1)->values();

        return [
            'jac' => $jac,
            'jal' => $jal
        ];
    }

    /**
     * Obtener GeoJSON de Comunas
     */
    public function obtenerComunasGeo()
    {
        $path = 'geojson/comunas_cali.json';
        
        if (Storage::exists($path)) {
            return json_decode(Storage::get($path), true);
        }
        
        // Fallback: intentar leer desde storage_path si Storage facade no lo encuentra
        // (dependiendo de la configuración de filesystems)
        $fullPath = storage_path('app/' . $path);
        if (file_exists($fullPath)) {
            return json_decode(file_get_contents($fullPath), true);
        }

        return null;
    }
}
