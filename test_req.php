<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$post = app(\App\Services\PostulacionService::class)->getPostulacionesPorOferta(20)->first();

echo json_encode($post->requerimientos->first()->toArray(), JSON_PRETTY_PRINT);
