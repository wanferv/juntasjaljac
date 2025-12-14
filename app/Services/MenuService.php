<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class MenuService
{
    public function getMenuForUser()
    {
        $user = Auth::user();

        if (!$user) {
            return [];
        }

        $permisos = $user->getAllPermissions()->pluck('name')->toArray();

        // Define tus menús y los permisos que requiere cada uno:
        $menu_definicion = [
            [
                'label' => 'Dashboard',
                'icon'  => 'ti ti-home',
                'route' => 'dashboard',
                'permiso' => 'ver_dashboard',
            ],
            [
                'label' => 'Usuarios',
                'icon'  => 'ti ti-users',
                'route' => 'users',
                'permiso' => 'gestionar_usuarios',
            ],
           
            [
                'label' => 'Juntas',
                'icon'  => 'ti ti-building-community',
                'permiso' => null,
                'children' => [
                    [
                        'label'   => 'Selección de Juntas',
                        'icon'    => 'ti ti-layout-grid',
                        'route'   => 'juntas.menu',
                        'permiso' => null,
                    ],
                    [
                        'label'   => 'Gestión de Juntas',
                        'icon'    => 'ti ti-list',
                        'route'   => 'juntas.index',
                        'permiso' => 'juntas.ver',
                    ],
                         [
                        'label'   => 'Ciudadanos',
                        'icon'    => 'ti ti-user-scan',
                        'route'   => 'ciudadanos.index', // Usar nombre de ruta si es posible
                        'permiso' => 'ciudadanos_view',
                    ],

                    [
                        'label'   => 'Miembros adm',
                        'icon'    => 'ti ti-users',
                        'route'   => 'miembros.index',
                        'permiso' => 'juntas.ver',
                    ],

                    [
                        'label'   => 'Documentos Blockchain',
                        'icon'    => 'ti ti-certificate',
                        'route'   => 'documentos.index',
                        'permiso' => 'documentos.ver', 
                    ],
                    [
                        'label'   => 'Contratos Inteligentes',
                        'icon'    => 'ti ti-robot',
                        'route'   => 'contratos.index',
                        'permiso' => 'contratos.ver', 
                    ],
                    [
                        'label'   => 'Accesos a Juntas',
                        'icon'    => 'ti ti-key',
                        'route'   => 'accesos.index',
                        'permiso' => 'accesosjuntas.ver', 
                    ],
                    [
                        'label'   => 'Mapa de Juntas',
                        'icon'    => 'ti ti-map-2',
                        'route'   => 'mapa.index',
                        'permiso' => 'juntas.ver',
                    ],
                    [
                        'label'   => 'Indicadores Bienestar',
                        'icon'    => 'ti ti-chart-radar',
                        'route'   => 'bienestar.index',
                        'permiso' => 'ciudadanos_view', // Usamos un permiso existente por ahora
                    ],
                ]
            ],
           
            [
                'label' => 'Utilidades',
                'icon'  => 'ti ti-sitemap',
                'permiso' => null,
                'children' => [
                    [
                        'label'   => 'Dignatarios',
                        'icon'    => 'ti ti-users-group',
                        'route'   => 'dignatarios.index',
                        'permiso' => 'juntas.ver',
                    ],
                    [
                        'label'   => 'Organigrama',
                        'icon'    => 'ti ti-sitemap',
                        'route'   => 'organigrama.index',
                        'permiso' => 'juntas.ver',
                    ],

                    [
                        'label'   => 'Gestión de Votaciones',
                        'icon'    => 'ti ti-settings',
                        'route'   => 'votaciones.index',
                        'permiso' => 'votaciones.ver', 
                    ],
                    [
                        'label'   => 'Portal Público',
                        'icon'    => 'ti ti-world',
                        'route'   => 'votaciones.dashboard.publico',
                        'permiso' => null,
                    ],
                    [
                        'label'   => 'Solicitudes Comunitarias',
                        'icon'    => 'ti ti-file-text',
                        'route'   => 'solicitudes.index',
                        'permiso' => 'solicitudes.ver',
                    ],

                    [
                        'label' => 'Análisis Predictivo',
                        'icon'  => 'ti ti-brain',
                        'route' => 'analytics.index',
                        'permiso' => 'analisispredictivo.ver',
                    ],
                ]
            ],
          
            [
                'label' => 'Proyectos Comunitarios',
                'icon'  => 'ti ti-building-community',
                'permiso' => null,
                'children' => [
                    [
                        'label'   => 'Ver Proyectos',
                        'icon'    => 'ti ti-eye',
                        'route'   => 'proyectos.publico.index',
                        'permiso' => null,
                    ],
                    [
                        'label'   => 'Administrar Proyectos',
                        'icon'    => 'ti ti-settings',
                        'route'   => 'proyectos.index',
                        'permiso' => 'proyectos.gestionar',
                    ],
                ]
            ],
            [
                'label' => 'Configuración',
                'icon'  => 'ti ti-settings',
                'permiso' => null,
                'children' => [
                   /*  [
                        'label' => 'Personas',
                        'icon'  => 'ti ti-user-plus',
                        'route' => 'personas',
                        'permiso' => 'gestionar_personas',
                    ],
                    [
                        'label' => 'Usuarios',
                        'icon'  => 'ti ti-users',
                        'route' => 'usuarios',
                        'permiso' => 'gestionar usuarios',
                    ], */
                    [
                        'label' => 'Roles y Permisos',
                        'icon'  => 'ti ti-shield-lock',
                        'route' => 'roles-permisos',
                        'permiso' => 'rolesypermisos',
                    ],
                    [
                        'label'   => 'Auditoría',
                        'icon'    => 'ti ti-clipboard-text',
                        'route'   => 'auditoria.index',
                        'permiso' => 'ver_auditoria',
                    ],
                    [
                        'label'   => 'Accesibilidad',
                        'icon'    => 'fas fa-universal-access',
                        'route'   => 'accesibilidad', // Manejado por JS
                        'permiso' => null,
                    ],
                ]
            ],
        ];

        $final_menus = [];

        foreach ($menu_definicion as $item) {
            // Verificar el permiso del ítem principal
            $tienePermiso = $this->checkPermission($item, $permisos);

            if ($tienePermiso) {
                // Si el ítem tiene hijos, filtra los hijos
                if (isset($item['children'])) {
                    $children = [];
                    foreach ($item['children'] as $child) {
                        if ($this->checkPermission($child, $permisos)) {
                            $children[] = $child;
                        }
                    }
                    // Si hay hijos que pasaron la validación, agrega el padre con los hijos filtrados
                    if (!empty($children)) {
                        $item['children'] = $children;
                        $final_menus[] = $item;
                    }
                } else {
                    // Si no tiene hijos, simplemente agrega el ítem al menú final
                    $final_menus[] = $item;
                }
            }
        }

        return $final_menus;
    }

    private function checkPermission($item, $permisos)
    {
        // Si el ítem no requiere un permiso, siempre lo incluye
        if (!isset($item['permiso']) || $item['permiso'] === null) {
            return true;
        }

        // Verifica si el permiso del ítem está en la lista de permisos del usuario
        return in_array($item['permiso'], $permisos);
    }
}
