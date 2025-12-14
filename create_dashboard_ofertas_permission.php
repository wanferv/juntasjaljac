<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

// Crear permiso
$permission = Permission::firstOrCreate([
    'name' => 'dashboard_ofertas_view',
    'guard_name' => 'web'
]);

echo "✅ Permiso 'dashboard_ofertas_view' creado/verificado\n";

// Asignar a roles de administración
$roles = Role::whereIn('name', ['Administrador General', 'admin'])->get();

foreach ($roles as $role) {
    if (!$role->hasPermissionTo('dashboard_ofertas_view')) {
        $role->givePermissionTo('dashboard_ofertas_view');
        echo "✅ Permiso asignado al rol: {$role->name}\n";
    } else {
        echo "ℹ️  Rol '{$role->name}' ya tiene el permiso\n";
    }
}

echo "\n✅ Proceso completado\n";
