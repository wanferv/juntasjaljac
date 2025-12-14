<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CiudadanosPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear permisos para la gestión de ciudadanos
        $permissions = [
            [
                'name' => 'ciudadanos_view',
                'description' => 'Ver listado de ciudadanos'
            ],
            [
                'name' => 'ciudadanos_create',
                'description' => 'Crear nuevos ciudadanos'
            ],
            [
                'name' => 'ciudadanos_update',
                'description' => 'Actualizar información de ciudadanos'
            ],
            [
                'name' => 'ciudadanos_delete',
                'description' => 'Eliminar (desactivar) ciudadanos'
            ],
            [
                'name' => 'ciudadanos_export',
                'description' => 'Exportar datos de ciudadanos'
            ],
            [
                'name' => 'ciudadanos_stats',
                'description' => 'Ver estadísticas de ciudadanos'
            ]
        ];

        // Crear los permisos si no existen
        foreach ($permissions as $permissionData) {
            Permission::firstOrCreate(
                ['name' => $permissionData['name']],
                [
                    'guard_name' => 'sanctum',
                    'description' => $permissionData['description']
                ]
            );
        }

        // Asignar todos los permisos al rol admin
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $permissionNames = collect($permissions)->pluck('name')->toArray();
            $adminRole->givePermissionTo($permissionNames);
            
            $this->command->info('Permisos de ciudadanos asignados al rol admin');
        } else {
            $this->command->warn('Rol admin no encontrado. Los permisos fueron creados pero no asignados.');
        }

        $this->command->info('Seeder de permisos de ciudadanos ejecutado exitosamente');
    }
}