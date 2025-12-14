<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Ciudadano;
use App\Models\AnalyticsSnapshot;
use App\Services\BienestarService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GenerateAnalyticsSnapshot extends Command
{
    protected $signature = 'analytics:snapshot {--ciudadano= : ID específico de ciudadano (opcional)}';
    protected $description = 'Genera una foto (snapshot) del estado actual de los indicadores de bienestar para el historial predictivo';

    protected $bienestarService;

    public function __construct(BienestarService $bienestarService)
    {
        parent::__construct();
        $this->bienestarService = $bienestarService;
    }

    public function handle()
    {
        $this->info('Iniciando generación de snapshots de analítica...');
        
        $ciudadanoId = $this->option('ciudadano');
        
        $query = Ciudadano::query();
        
        if ($ciudadanoId) {
            $query->where('id', $ciudadanoId);
        }

        // Procesar en chunks para no saturar memoria
        $query->chunk(100, function ($ciudadanos) {
            foreach ($ciudadanos as $ciudadano) {
                try {
                    // 1. Calcular indicadores actuales usando el servicio existente
                    $detalle = $this->bienestarService->obtenerDetalleCiudadano($ciudadano->id);
                    
                    $scores = [
                        'salud' => 0,
                        'vivienda' => 0,
                        'educacion' => 0,
                        'alimentacion' => 0,
                        'empleo' => 0
                    ];

                    // Mapeo de categorías a dimensiones
                    // Nota: El puntaje de bienestar es "privación" (malo), pero para el snapshot queremos "calidad" (bueno).
                    // Asumiremos una base de 100 y restaremos la privación, o usaremos lógica inversa.
                    // Por simplicidad y consistencia con el seeder (0-100 donde 100 es mejor),
                    // vamos a invertir la lógica: Score = 100 - (Puntaje Privación * Factor).
                    // Como no sabemos el factor exacto de normalización, usaremos una heurística simple:
                    // Si el puntaje de privación es alto, el score es bajo.
                    
                    $privacionPorDimension = [
                        'salud' => 0,
                        'vivienda' => 0,
                        'educacion' => 0,
                        'alimentacion' => 0,
                        'empleo' => 0
                    ];

                    foreach ($detalle['indicadores'] as $ind) {
                        $categoria = strtolower($ind['categoria'] ?? '');
                        $nombre = strtolower($ind['indicador'] ?? '');
                        $puntaje = $ind['puntaje'];

                        if (str_contains($categoria, 'salud') || str_contains($nombre, 'salud')) {
                            $privacionPorDimension['salud'] += $puntaje;
                        } elseif (str_contains($categoria, 'vivienda') || str_contains($nombre, 'vivienda') || str_contains($nombre, 'servicios')) {
                            $privacionPorDimension['vivienda'] += $puntaje;
                        } elseif (str_contains($categoria, 'educaci') || str_contains($nombre, 'educaci')) {
                            $privacionPorDimension['educacion'] += $puntaje;
                        } elseif (str_contains($categoria, 'aliment') || str_contains($nombre, 'aliment')) {
                            $privacionPorDimension['alimentacion'] += $puntaje;
                        } elseif (str_contains($categoria, 'trabajo') || str_contains($nombre, 'empleo') || str_contains($nombre, 'ingreso')) {
                            $privacionPorDimension['empleo'] += $puntaje;
                        }
                    }

                    // Convertir Privación a Score de Calidad (0-100)
                    // Asumimos que una privación de 0 es Score 100.
                    // Y una privación alta (ej. 20) baja el score.
                    // Ajuste arbitrario: Score = max(0, 100 - (Privación * 5))
                    
                    foreach ($privacionPorDimension as $key => $val) {
                        $scores[$key] = max(0, 100 - ($val * 5));
                    }

                    // Calcular ICV Total (Promedio)
                    $icvTotal = array_sum($scores) / 5;

                    // Guardar Snapshot
                    AnalyticsSnapshot::updateOrCreate(
                        [
                            'id_ciudadano' => $ciudadano->id,
                            'fecha_corte' => Carbon::now()->startOfMonth()->format('Y-m-d')
                        ],
                        [
                            'score_salud' => $scores['salud'],
                            'score_vivienda' => $scores['vivienda'],
                            'score_educacion' => $scores['educacion'],
                            'score_alimentacion' => $scores['alimentacion'],
                            'score_empleo' => $scores['empleo'],
                            'icv_total' => $icvTotal
                        ]
                    );

                } catch (\Exception $e) {
                    Log::error("Error generando snapshot para ciudadano {$ciudadano->id}: " . $e->getMessage());
                }
            }
            $this->info('Procesado lote de 100 ciudadanos...');
        });

        $this->info('¡Generación de snapshots completada!');
    }
}
