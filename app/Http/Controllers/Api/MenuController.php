<?php

// app/Http/Controllers/Api/MenuController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MenuController extends Controller
{
    public function index(Request $request)
    {
            $user = Auth::user(); // Usa Auth::user() para obtener el usuario autenticado

                  //  dd(Auth::user()->getAllPermissions()->pluck('name')->toArray()); 

            if (!$user) {
                // Devolver un JSON de error si el usuario no está autenticado
                return response()->json(['message' => 'Unauthenticated.'], 401);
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
                    'label' => 'Ciudadanos',
                    'icon'  => 'ti ti-users-group',
                    'permiso' => null,
                    'children' => [
                        [
                            'label'   => 'Ciudadanos',
                            'icon'    => 'ti ti-user-scan',
                            'route'   => 'ciudadanos',
                            'permiso' => 'ciudadanos_view',
                        ],
                    ]
                ],             

                [
                    'label' => 'Juntas',
                    'icon'  => 'ti ti-building-community',
                    'permiso' => null,
                    'children' => [
                        [
                            'label'   => 'Gestión de Juntas',
                            'icon'    => 'ti ti-list',
                            'route'   => 'juntas',
                            'permiso' => 'juntas.ver',
                        ],
                        [
                            'label'   => 'Miembros',
                            'icon'    => 'ti ti-users',
                            'route'   => 'miembros',
                            'permiso' => 'juntas.ver',
                        ],
                        [
                            'label'   => 'Mapa de Juntas',
                            'icon'    => 'ti ti-map-2',
                            'route'   => 'mapa',
                            'permiso' => 'juntas.ver',
                        ],
                    ]
                ],

                [
                    'label' => 'Configuración',
                    'icon'  => 'ti ti-settings',
                    'permiso' => null, 
                    'children' => [

                            [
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
                            ],                      
                        
                            [
                                'label' => 'Roles y Permisos',
                                'icon'  => 'ti ti-shield-lock',
                                'route' => 'roles-permisos',
                                'permiso' => 'rolesypermisos',
                            ],

                            [
                                'label'   => 'Auditoría',
                                'icon'    => 'ti ti-clipboard-text',
                                'route'   => 'auditoria',
                                'permiso' => 'ver_auditoria',
                            ],
                            [
                                'label'   => 'Accesibilidad',
                                'icon'    => 'ti ti-universal-access',
                                'route'   => 'accesibilidad',
                                'permiso' => null,
                            ],
                    ]
                ],

             

               
            ];

            // Log::info('Datos del permisos:', ['permisos' => $permisos]);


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
        
        // Añade title=label y garantiza children=[] para la respuesta JSON
        $final_menus = array_map(function ($item) {
            $item['title'] = $item['label'];
            if (!isset($item['children'])) {
                $item['children'] = [];
            } else {
                $item['children'] = array_map(function ($child) {
                    $child['title'] = $child['label'];
                    $child['children'] = [];
                    return $child;
                }, $item['children']);
            }
            return $item;
        }, $final_menus);

        return response()->json($final_menus);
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