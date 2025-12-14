<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class MonitoreoPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear permiso para monitoreo
        $permiso = Permission::firstOrCreate(
            ['name' => 'monitoreo_view'],
            ['guard_name' => 'web']
        );

        // Asignar a roles (ajusta según tu estructura)
        $adminRole = Role::where('name', 'Super Admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo($permiso);
        }

        $this->command->info('Permiso de monitoreo creado y asignado correctamente.');
    }
}

