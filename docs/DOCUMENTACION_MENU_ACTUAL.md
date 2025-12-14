# Documentación Técnica del Sistema de Menú Actual

Este documento describe la arquitectura, estructura de datos y lógica del sistema de menú actual para facilitar su replicación en otros proyectos Laravel.

## 1. Arquitectura General

El sistema de menú es **dinámico** y se genera en tiempo de ejecución basado en los permisos del usuario autenticado. Funciona en dos entornos:
1.  **Web (Blade):** Inyectado globalmente en las vistas a través de un View Composer.
2.  **API (JSON):** Servido a través de un controlador para aplicaciones móviles o clientes externos.

### Componentes Clave

| Componente | Archivo | Responsabilidad |
| :--- | :--- | :--- |
| **Servicio (Lógica)** | `app/Services/MenuService.php` | Define la estructura del menú y filtra por permisos. |
| **View Composer** | `app/View/Composers/MenuComposer.php` | Inyecta la variable `$topMenuItems` en el layout principal. |
| **Provider** | `app/Providers/AppServiceProvider.php` | Registra el View Composer. |
| **Vista (Frontend)** | `resources/views/layouts/tabler.blade.php` | Renderiza el HTML del menú (Navbar). |
| **API Controller** | `app/Http/Controllers/Api/MenuController.php` | Retorna el menú en formato JSON para clientes externos. |

---

## 2. Estructura de Datos

El menú se define como un **array multidimensional** en `MenuService.php`. Cada ítem tiene la siguiente estructura:

```php
[
    'label'   => 'Título del Ítem',      // Texto visible
    'icon'    => 'ti ti-home',           // Clase de icono (Tabler Icons)
    'route'   => 'dashboard',            // Nombre de la ruta Laravel (route name)
    'permiso' => 'ver_dashboard',        // String del permiso (Spatie) o null
    'children' => [                      // Array opcional de sub-ítems
        [
            'label' => 'Sub Ítem',
            ...
        ]
    ]
]
```

### Reglas de Definición:
*   **`permiso`**: Si es `null`, el ítem es visible para todos los usuarios autenticados. Si tiene un string, se valida contra `spatie/laravel-permission`.
*   **`route`**: Debe coincidir con el nombre definido en `routes/web.php`.
*   **`icon`**: Utiliza la librería **Tabler Icons** (prefijo `ti ti-`).

---

## 3. Lógica de Filtrado y Permisos

El sistema utiliza `spatie/laravel-permission`.

1.  **Obtención de Permisos:** Se cargan todos los permisos del usuario: `$user->getAllPermissions()->pluck('name')->toArray()`.
2.  **Iteración:** Se recorre el array de definición del menú.
3.  **Validación:**
    *   Si el ítem padre no tiene permiso, se descarta.
    *   Si tiene hijos (`children`), se filtran los hijos uno por uno.
    *   **Importante:** Si un ítem padre tiene hijos, pero todos sus hijos son filtrados (el usuario no tiene permiso para ninguno), el padre **tampoco se muestra**.

---

## 4. Integración Frontend (Blade)

El menú se renderiza en `layouts/tabler.blade.php`.

### Características del Renderizado:
*   **Estado Activo (`active`):** Se utiliza `request()->routeIs($item['route'])` para marcar el ítem actual.
*   **Dropdowns:** Soporta anidamiento de un nivel (Padre -> Hijos).
*   **Responsive:** Se adapta al navbar de Tabler UI (Bootstrap 5 modificado).

**Snippet de Renderizado (Simplificado):**
```blade
<ul class="navbar-nav">
    @foreach($topMenuItems as $item)
        @if(isset($item['children']))
            <!-- Renderizar Dropdown -->
        @else
            <!-- Renderizar Link Simple -->
            <li class="nav-item {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                <a class="nav-link" href="{{ route($item['route']) }}">
                    <i class="{{ $item['icon'] }}"></i> {{ $item['label'] }}
                </a>
            </li>
        @endif
    @endforeach
</ul>
```

---

## 5. Integración API

El `MenuController` retorna una estructura JSON idéntica a la del servicio, pero añade una transformación para asegurar compatibilidad con clientes frontend (React/Vue/Mobile):

*   Añade propiedad `title` (copia de `label`).
*   Asegura que `children` sea siempre un array (aunque esté vacío) para evitar errores en el cliente.

**Respuesta JSON Ejemplo:**
```json
[
    {
        "label": "Dashboard",
        "title": "Dashboard",
        "icon": "ti ti-home",
        "route": "dashboard",
        "children": []
    }
]
```

## 6. Requisitos para Replicación

Para implementar este menú en otro proyecto, necesitas:

1.  **Paquetes:**
    *   `spatie/laravel-permission`
    *   Iconos: Tabler Icons (CSS).
2.  **Archivos a Copiar:**
    *   `app/Services/MenuService.php`
    *   `app/View/Composers/MenuComposer.php`
3.  **Configuración:**
    *   Registrar el composer en `AppServiceProvider`.
    *   Asegurar que las rutas definidas en el array existan en el nuevo proyecto.
