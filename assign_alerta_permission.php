<?php

use App\Models\User;

// Obtener el primer usuario (administrador)
$user = User::first();

if ($user) {
    $user->givePermissionTo('alertas_tempranas_view');
    echo "✅ Permiso 'alertas_tempranas_view' asignado al usuario: {$user->name} ({$user->email})\n";
} else {
    echo "❌ No se encontró ningún usuario en la base de datos\n";
}

// Opcional: Asignar a todos los administradores
$admins = User::role('admin')->get();
foreach ($admins as $admin) {
    $admin->givePermissionTo('alertas_tempranas_view');
    echo "✅ Permiso asignado también a: {$admin->name}\n";
}
