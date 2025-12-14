<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

// Listar todos los roles disponibles
echo "=== Roles Disponibles ===\n";
$roles = Role::all();
foreach ($roles as $role) {
    echo "- ID: {$role->id}, Nombre: {$role->name}\n";
}
echo "\n";

// Buscar el primer rol (normalmente Admin o Administrador)
$adminRole = Role::first();

if (!$adminRole) {
    echo "❌ No se encontró ningún rol en el sistema\n";
    exit(1);
}

echo "✅ Usando rol: {$adminRole->name} (ID: {$adminRole->id})\n\n";

// Permisos de localidades a asignar
$permisos = [
    'localidades.ver',
    'localidades.crear',
    'localidades.editar',
    'localidades.eliminar',
];

foreach ($permisos as $permiso) {
    if (Permission::where('name', $permiso)->exists()) {
        try {
            $adminRole->givePermissionTo($permiso);
            echo "✅ Permiso '{$permiso}' asignado al rol {$adminRole->name}\n";
        } catch (\Exception $e) {
            echo "⚠️  Error al asignar '{$permiso}': " . $e->getMessage() . "\n";
        }
    } else {
        echo "⚠️  Permiso '{$permiso}' no existe\n";
    }
}

// Limpiar caché de permisos
app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

echo "\n✅ Permisos de Localidades asignados correctamente al rol {$adminRole->name}\n";
echo "✅ Caché de permisos limpiado\n";
