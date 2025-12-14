<?php

use App\Services\AnalyticsService;
use App\Models\AnalyticsSnapshot;
use Illuminate\Support\Facades\Log;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Iniciando prueba de Analytics...\n";

try {
    // 1. Simular selección de IDs (Lógica del Controller)
    echo "Seleccionando ciudadanos aleatorios...\n";
    $ciudadanoIds = AnalyticsSnapshot::select('id_ciudadano')
        ->distinct()
        ->inRandomOrder()
        ->limit(5)
        ->pluck('id_ciudadano')
        ->toArray();

    if (empty($ciudadanoIds)) {
        echo "ERROR: No se encontraron ciudadanos con historial.\n";
        exit(1);
    }

    echo "IDs seleccionados: " . implode(', ', $ciudadanoIds) . "\n";

    // 2. Instanciar Servicio
    $service = new AnalyticsService();

    // 3. Ejecutar Predicción
    echo "Ejecutando servicio de predicción...\n";
    $result = $service->predictForCitizens($ciudadanoIds);

    echo "Resultado:\n";
    echo json_encode($result, JSON_PRETTY_PRINT) . "\n";

} catch (\Exception $e) {
    echo "EXCEPCIÓN CAPTURADA:\n";
    echo $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
