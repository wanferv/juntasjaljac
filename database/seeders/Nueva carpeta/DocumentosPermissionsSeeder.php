<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DocumentosPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resetear caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ========== PERMISOS PARA DOCUMENTOS SEGUROS ==========
        $documentosPermissions = [
            'documentos.ver' => 'Ver documentos',
            'documentos.crear' => 'Crear documentos',
            'documentos.editar' => 'Editar estado de documentos',
            'documentos.firmar' => 'Firmar documentos digitalmente',
            'documentos.veranexos' => 'Ver y descargar anexos de documentos',
            'documentos.nuevaversion' => 'Subir nueva versión de documentos',
        ];

        foreach ($documentosPermissions as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web']
            );
        }

        // ========== ASIGNAR PERMISOS AL ROL ADMINISTRADOR ==========
        $adminRole = Role::where('name', 'Administrador')->first();
        
        if ($adminRole) {
            $adminRole->givePermissionTo([
                'documentos.ver',
                'documentos.crear',
                'documentos.editar',
                'documentos.firmar',
                'documentos.veranexos',
                'documentos.nuevaversion',
            ]);

            $this->command->info('✓ Permisos de Documentos asignados al rol Administrador');
        }

        // ========== CREAR ROL ESPECÍFICO PARA GESTIÓN DE DOCUMENTOS ==========
        $documentosRole = Role::firstOrCreate(
            ['name' => 'Gestor de Documentos'],
            ['guard_name' => 'web']
        );

        $documentosRole->givePermissionTo([
            'documentos.ver',
            'documentos.crear',
            'documentos.veranexos',
            'documentos.firmar',
        ]);

        $this->command->info('✓ Rol "Gestor de Documentos" creado con permisos básicos');

        $this->command->info('========================================');
        $this->command->info('Permisos de Documentos Seguros creados exitosamente');
        $this->command->info('========================================');
    }
}
