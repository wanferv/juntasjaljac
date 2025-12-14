<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->boot();

$user = App\Models\User::first();

if ($user) {
    $token = $user->createToken('ciudadanos-app')->plainTextToken;
    echo "Token generado: " . $token . "\n";
    echo "Copia este token y ejecuta en la consola del navegador:\n";
    echo "localStorage.setItem('sanctum_token', '" . $token . "');\n";
} else {
    echo "No se encontró ningún usuario.\n";
}