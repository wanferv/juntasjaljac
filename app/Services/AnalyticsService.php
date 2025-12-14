<?php

namespace App\Services;

use App\Models\AnalyticsSnapshot;
use App\Models\Ciudadano;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * Generar predicciones para una lista de ciudadanos.
     *
     * @param array $ciudadanoIds
     * @return array
     */
    public function predictForCitizens(array $ciudadanoIds)
    {
        // 1. Obtener historia
        $snapshots = AnalyticsSnapshot::whereIn('id_ciudadano', $ciudadanoIds)
            ->orderBy('fecha_corte', 'asc')
            ->get();
            
        $groupedSnapshots = $snapshots->groupBy('id_ciudadano');

        $payload = ['ciudadanos' => []];

        foreach ($ciudadanoIds as $id) {
            if (isset($groupedSnapshots[$id])) {
                $history = $groupedSnapshots[$id]->map(function ($item) {
                    return [
                        'fecha_corte' => $item->fecha_corte->format('Y-m-d'),
                        'score_salud' => $item->score_salud,
                        'score_vivienda' => $item->score_vivienda,
                        'score_educacion' => $item->score_educacion,
                        'score_alimentacion' => $item->score_alimentacion,
                        'score_empleo' => $item->score_empleo,
                        'icv_total' => $item->icv_total,
                    ];
                })->toArray();

                $payload['ciudadanos'][] = [
                    'id' => $id,
                    'history' => $history
                ];
            }
        }

        // 2. Llamar a Python
        $scriptPath = base_path('analytics/predict_icv.py');
        
        // Usar el entorno virtual si existe, sino el global
        // Normalizar separadores para Windows
        $venvPython = str_replace('/', DIRECTORY_SEPARATOR, base_path('analytics/venv/Scripts/python.exe'));
        
        if (file_exists($venvPython)) {
            $pythonExec = $venvPython;
        } else {
            $pythonExec = 'python'; // Fallback
        }
        
        // Crear archivo temporal para el payload
        $tempFile = tempnam(sys_get_temp_dir(), 'analytics_payload_');
        file_put_contents($tempFile, json_encode($payload));

        // Construir comando seguro pasando el archivo temporal como argumento
        $command = '"' . $pythonExec . '" "' . $scriptPath . '" "' . $tempFile . '"';
        
        Log::info("Ejecutando comando de predicción: " . $command);

        // Ejecutar sin input pipe, ya que pasamos archivo
        // Importante: Pasar SystemRoot para evitar error WinError 10106 en imports de socket/asyncio
        $systemRoot = getenv('SystemRoot') ?: 'C:\\Windows';
        $result = Process::env([
            'SystemRoot' => $systemRoot,
            'SYSTEMROOT' => $systemRoot,
            'TEMP' => sys_get_temp_dir(),
            'TMP' => sys_get_temp_dir(),
            'PATH' => getenv('PATH')
        ])->run($command);

        // Eliminar archivo temporal
        @unlink($tempFile);

        if ($result->failed()) {
            Log::error("Error ejecutando script de predicción. Exit Code: " . $result->exitCode());
            Log::error("Output: " . $result->output());
            Log::error("Error Output: " . $result->errorOutput());
            return ['status' => 'error', 'message' => 'Error en motor de análisis: ' . $result->errorOutput()];
        }

        $output = $result->output();
        Log::info("Salida del script: " . substr($output, 0, 200) . "..."); // Loguear primeros 200 chars

        $decoded = json_decode($output, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
             Log::error("Error decodificando JSON de Python: " . json_last_error_msg());
             Log::error("Raw Output: " . $output);
             return ['status' => 'error', 'message' => 'Error procesando respuesta del motor'];
        }

        return $decoded;
    }

    /**
     * Obtener estadísticas críticas globales basadas en el último snapshot de cada ciudadano.
     */
    public function getCriticalStats()
    {
        // Obtener el último snapshot de cada ciudadano
        // Usamos una subquery para filtrar solo el último registro por fecha
        $latestSnapshots = AnalyticsSnapshot::select('gup_analytics_snapshots.*')
            ->join(
                DB::raw('(SELECT id_ciudadano, MAX(fecha_corte) as max_fecha FROM gup_analytics_snapshots GROUP BY id_ciudadano) as latest'),
                function ($join) {
                    $join->on('gup_analytics_snapshots.id_ciudadano', '=', 'latest.id_ciudadano')
                        ->on('gup_analytics_snapshots.fecha_corte', '=', 'latest.max_fecha');
                }
            )
            ->get();

        $totalCiudadanos = $latestSnapshots->count();
        if ($totalCiudadanos == 0) {
            return [
                'total' => 0,
                'criticos_icv' => 0,
                'criticos_salud' => 0,
                'criticos_vivienda' => 0,
                'criticos_educacion' => 0,
                'criticos_alimentacion' => 0,
                'criticos_empleo' => 0,
            ];
        }

        // Definir umbrales de riesgo (Scores bajos = Malo)
        $umbralCritico = 40;

        return [
            'total' => $totalCiudadanos,
            'criticos_icv' => $latestSnapshots->where('icv_total', '<', $umbralCritico)->count(),
            'criticos_salud' => $latestSnapshots->where('score_salud', '<', $umbralCritico)->count(),
            'criticos_vivienda' => $latestSnapshots->where('score_vivienda', '<', $umbralCritico)->count(),
            'criticos_educacion' => $latestSnapshots->where('score_educacion', '<', $umbralCritico)->count(),
            'criticos_alimentacion' => $latestSnapshots->where('score_alimentacion', '<', $umbralCritico)->count(),
            'criticos_empleo' => $latestSnapshots->where('score_empleo', '<', $umbralCritico)->count(),
        ];
    }

    /**
     * Obtener detalles completos de un ciudadano para el modal de análisis.
     * Incluye: Indicadores actuales, Historial de Snapshots y Sugerencias generadas.
     */
    public function getCitizenDetails($id)
    {
        // 1. Obtener datos actuales (usando BienestarService)
        // Instanciamos BienestarService manualmente o lo inyectamos si fuera un Controller, 
        // aquí lo instanciamos directo para no cambiar el constructor y romper compatibilidad rápida.
        $bienestarService = app(BienestarService::class);
        $detalleActual = $bienestarService->obtenerDetalleCiudadano($id);

        // 2. Obtener historial de snapshots
        $historial = AnalyticsSnapshot::where('id_ciudadano', $id)
            ->orderBy('fecha_corte', 'asc')
            ->get()
            ->map(function ($snap) {
                return [
                    'fecha' => $snap->fecha_corte->format('Y-m-d'),
                    'icv' => $snap->icv_total,
                    'salud' => $snap->score_salud,
                    'vivienda' => $snap->score_vivienda,
                    'educacion' => $snap->score_educacion,
                    'alimentacion' => $snap->score_alimentacion,
                    'empleo' => $snap->score_empleo,
                ];
            });

        // 3. Generar Sugerencias basadas en los indicadores actuales
        // Si un indicador tiene puntaje alto (significa privación alta), generamos sugerencia.
        $sugerencias = [];
        foreach ($detalleActual['indicadores'] as $ind) {
            if ($ind['puntaje'] > 0) { // Si tiene puntaje de privación > 0, es algo negativo
                $sugerencias[] = [
                    'dimension' => $ind['categoria'],
                    'problema' => $ind['indicador'] . ': ' . $ind['valor'],
                    'accion' => 'Revisar programas de apoyo para ' . strtolower($ind['categoria']),
                    'prioridad' => $ind['puntaje'] >= 5 ? 'Alta' : 'Media'
                ];
            }
        }

        return [
            'ciudadano' => $detalleActual['ciudadano'],
            'indicadores_actuales' => $detalleActual['indicadores'],
            'historial' => $historial,
            'sugerencias' => $sugerencias
        ];
    }
}
