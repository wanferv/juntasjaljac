<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

// Crear permisos (especificar guard 'web')
$permisoContratos = Permission::firstOrCreate(['name' => 'contratos.ver', 'guard_name' => 'web']);
$permisoDocumentos = Permission::firstOrCreate(['name' => 'documentos.ver', 'guard_name' => 'web']);

echo "Permisos creados correctamente\n";

// Asignar a rol Admin (si existe) con guard web
$adminRole = Role::where('name', 'Admin')->where('guard_name', 'web')->first();
if ($adminRole) {
    $adminRole->givePermissionTo($permisoContratos);
    $adminRole->givePermissionTo($permisoDocumentos);
    echo "Permisos asignados al rol Admin (web)\n";
}

// Asignar también a rol SuperAdmin si existe
$superAdminRole = Role::where('name', 'SuperAdmin')->where('guard_name', 'web')->first();
if ($superAdminRole) {
    $superAdminRole->givePermissionTo($permisoContratos);
    $superAdminRole->givePermissionTo($permisoDocumentos);
    echo "Permisos asignados al rol SuperAdmin (web)\n";
}

// Asignar a todos los roles con guard web
$allRoles = Role::where('guard_name', 'web')->get();
foreach ($allRoles as $role) {
    $role->givePermissionTo($permisoContratos);
    $role->givePermissionTo($permisoDocumentos);
    echo "Permisos asignados al rol: {$role->name}\n";
}

echo "Proceso completado\n";
