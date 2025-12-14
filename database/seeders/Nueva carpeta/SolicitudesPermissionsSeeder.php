<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SolicitudesPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear permisos
        $permisos = [
            'solicitudes.ver' => 'Ver solicitudes comunitarias',
            'solicitudes.crear' => 'Crear solicitudes comunitarias',
            'solicitudes.editar' => 'Editar solicitudes comunitarias',
            'solicitudes.eliminar' => 'Eliminar solicitudes comunitarias',
            'solicitudes.asignar' => 'Asignar solicitudes a usuarios',
            'solicitudes.cambiar_estado' => 'Cambiar estado de solicitudes',
            'solicitudes.calificar' => 'Calificar solicitudes',
            'solicitudes.estadisticas' => 'Ver estadísticas de solicitudes',
        ];

        foreach ($permisos as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name],
                ['guard_name' => 'web']
            );
        }

        // Asignar permisos al rol admin
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo(array_keys($permisos));
        }
    }
}
