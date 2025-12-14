<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ProyectosPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Crear permisos para el módulo de proyectos comunitarios
        $permisos = [
            'proyectos.gestionar' => 'Gestionar proyectos comunitarios',
            'proyectos.ver' => 'Ver proyectos comunitarios',
            'proyectos.crear' => 'Crear proyectos comunitarios',
            'proyectos.editar' => 'Editar proyectos comunitarios',
            'proyectos.eliminar' => 'Eliminar proyectos comunitarios',
            'proyectos.cambiar_estado' => 'Cambiar estado de proyectos',
            'proyectos.subir_documentos' => 'Subir documentos a proyectos',
            'proyectos.moderar_comentarios' => 'Moderar comentarios de proyectos',
            'proyectos.ver_estadisticas' => 'Ver estadísticas de proyectos',
        ];

        foreach ($permisos as $nombre => $descripcion) {
            // Crear permiso para guard web
            Permission::firstOrCreate(
                ['name' => $nombre, 'guard_name' => 'web'],
                []
            );
            
            // Crear permiso para guard sanctum (API)
            Permission::firstOrCreate(
                ['name' => $nombre, 'guard_name' => 'sanctum'],
                []
            );
        }

        // Asignar permisos al rol de administrador si existe
        $adminRole = Role::where('name', 'admin')->orWhere('name', 'Administrador')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo(array_keys($permisos));
            $this->command->info('✓ Permisos de proyectos asignados al rol: ' . $adminRole->name);
        }

        // Asignar permisos de solo lectura a roles de consulta si existen
        $consultorRole = Role::where('name', 'consultor')->orWhere('name', 'Consultor')->first();
        if ($consultorRole) {
            $consultorRole->givePermissionTo([
                'proyectos.ver',
                'proyectos.ver_estadisticas'
            ]);
            $this->command->info('✓ Permisos de consulta asignados al rol: ' . $consultorRole->name);
        }

        // Asignar permisos básicos a gestores de juntas si existen
        $gestorRole = Role::where('name', 'gestor_junta')->orWhere('name', 'Gestor de Junta')->first();
        if ($gestorRole) {
            $gestorRole->givePermissionTo([
                'proyectos.ver',
                'proyectos.crear',
                'proyectos.editar',
                'proyectos.subir_documentos',
                'proyectos.ver_estadisticas'
            ]);
            $this->command->info('✓ Permisos de gestión básica asignados al rol: ' . $gestorRole->name);
        }

        $this->command->info('✓ Permisos del módulo de Proyectos Comunitarios creados exitosamente');
    }
}
