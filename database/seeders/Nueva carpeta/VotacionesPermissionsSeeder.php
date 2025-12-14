<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class VotacionesPermissionsSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'votaciones.ver',
            'votaciones.crear',
            'votaciones.editar',
            'votaciones.eliminar',
            'votaciones.votar',
            'votaciones.ver_resultados',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'sanctum']);
        }

        // Assign to Admin role
        $role = Role::firstOrCreate(['name' => 'Admin']);
        $role->givePermissionTo($permissions);
        
        // Assign basic permissions to User role
        $userRole = Role::firstOrCreate(['name' => 'User']);
        $userRole->givePermissionTo(['votaciones.ver', 'votaciones.votar']);
    }
}
