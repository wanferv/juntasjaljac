<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class JuntasPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resetear caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ========== PERMISOS PARA JUNTAS ==========
        $juntasPermissions = [
            'juntas.ver' => 'Ver juntas',
            'juntas.crear' => 'Crear juntas',
            'juntas.editar' => 'Editar juntas',
            'juntas.eliminar' => 'Eliminar juntas',
        ];

        foreach ($juntasPermissions as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web']
            );
        }

        // ========== PERMISOS PARA LOCALIDADES ==========
        $localidadesPermissions = [
            'localidades.ver' => 'Ver localidades',
            'localidades.crear' => 'Crear localidades',
            'localidades.editar' => 'Editar localidades',
            'localidades.eliminar' => 'Eliminar localidades',
        ];

        foreach ($localidadesPermissions as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web']
            );
        }

        // ========== ASIGNAR PERMISOS AL ROL ADMINISTRADOR ==========
        $adminRole = Role::where('name', 'Administrador')->first();
        
        if ($adminRole) {
            // Juntas
            $adminRole->givePermissionTo([
                'juntas.ver',
                'juntas.crear',
                'juntas.editar',
                'juntas.eliminar',
            ]);

            // Localidades
            $adminRole->givePermissionTo([
                'localidades.ver',
                'localidades.crear',
                'localidades.editar',
                'localidades.eliminar',
            ]);

            $this->command->info('✓ Permisos de Juntas asignados al rol Administrador');
        }

        // ========== CREAR ROL ESPECÍFICO PARA GESTIÓN DE JUNTAS ==========
        $juntasRole = Role::firstOrCreate(
            ['name' => 'Gestor de Juntas'],
            ['guard_name' => 'web']
        );

        $juntasRole->givePermissionTo([
            'juntas.ver',
            'juntas.crear',
            'juntas.editar',
            'localidades.ver',
        ]);

        $this->command->info('✓ Rol "Gestor de Juntas" creado con permisos básicos');

        $this->command->info('========================================');
        $this->command->info('Permisos de Juntas y Localidades creados exitosamente');
        $this->command->info('========================================');
    }
}
