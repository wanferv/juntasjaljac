# Guía de Implementación: Tablas tipo Tarjeta (Card-Tables)

Este documento describe cómo implementar el estilo de tablas con filas separadas tipo "tarjeta", utilizado en los módulos de **Juntas** y **Ciudadanos**. Este diseño mejora la legibilidad y moderniza la interfaz, separando cada registro visualmente.

## 1. Concepto Visual

- **Filas Separadas**: Cada `<tr>` se comporta como una tarjeta independiente con espacio entre ellas.
- **Bordes Redondeados**: Las esquinas de cada fila están redondeadas.
- **Franja de Color**: Cada fila tiene un borde izquierdo de color rotativo para identificación visual rápida.
- **Efecto Hover**: Al pasar el mouse, la fila se eleva ligeramente y aumenta su sombra.

## 2. Implementación CSS

Agrega el siguiente bloque de estilos en tu vista (o en un archivo CSS global). Asegúrate de asignar un ID único a tu tabla (ej. `#miTablaPersonalizada`) y reemplazar el selector en el CSS.

```css
<style>
    /* Configuración de la tabla para permitir espaciado */
    #miTablaPersonalizada {
        border-collapse: separate;
        border-spacing: 0 10px; /* Espacio vertical entre filas */
    }
    
    /* Estilo de los encabezados */
    #miTablaPersonalizada thead th {
        border-bottom: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6c757d;
        background: transparent;
        padding-bottom: 0.5rem;
    }
    
    /* Estilo base de la fila (tarjeta) */
    #miTablaPersonalizada tbody tr {
        background-color: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    
    /* Efecto Hover */
    #miTablaPersonalizada tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(0,0,0,0.08);
        z-index: 1;
        position: relative;
    }
    
    /* Celdas internas */
    #miTablaPersonalizada tbody td {
        background-color: #fff;
        border-top: 1px solid #f0f2f5;
        border-bottom: 1px solid #f0f2f5;
        padding-top: 1rem;
        padding-bottom: 1rem;
        vertical-align: middle;
    }
    
    /* Primera celda: Borde izquierdo de color y esquinas izquierdas */
    #miTablaPersonalizada tbody td:first-child {
        border-left-width: 5px;
        border-left-style: solid;
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
        border-left-color: transparent; /* Se define dinámicamente en el HTML/JS */
        border-top: 1px solid #f0f2f5;
        border-bottom: 1px solid #f0f2f5;
    }
    
    /* Última celda: Esquinas derechas */
    #miTablaPersonalizada tbody td:last-child {
        border-right: 1px solid #f0f2f5;
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
    }
</style>
```

## 3. Estructura HTML y Lógica de Colores

### Opción A: Blade (Renderizado en Servidor)

```blade
@php
    $colors = ['#f59f00', '#d63939', '#206bc4', '#2fb344', '#6574cd', '#f66d9b'];
@endphp

<table class="table table-vcenter table-hover" id="miTablaPersonalizada">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $index => $item)
            @php
                $color = $colors[$index % count($colors)];
            @endphp
            <tr>
                <!-- Aplicar el color en la primera celda -->
                <td style="border-left: 5px solid {{ $color }} !important;">
                    {{ $item->id }}
                </td>
                <td>{{ $item->nombre }}</td>
                <td>{{ $item->estado }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
```

### Opción B: Alpine.js (Renderizado en Cliente)

Si usas Alpine.js para renderizar la tabla dinámicamente:

**1. Definir colores en el componente:**
```javascript
window.miComponente = function() {
    return {
        items: [],
        // Paleta de colores
        rowColors: ['#f59f00', '#d63939', '#206bc4', '#2fb344', '#6574cd', '#f66d9b'],
        
        // ... resto de la lógica
    }
}
```

**2. Template HTML:**
```html
<table class="table table-vcenter table-hover" id="miTablaPersonalizada">
    <thead>...</thead>
    <tbody>
        <template x-for="(item, index) in items" :key="item.id">
            <tr>
                <!-- Aplicar color dinámicamente usando el índice -->
                <td :style="`border-left: 5px solid ${rowColors[index % rowColors.length]} !important;`">
                    <span x-text="item.id"></span>
                </td>
                <td x-text="item.nombre"></td>
                <!-- ... -->
            </tr>
        </template>
    </tbody>
</table>
```

## 4. Recomendaciones

1.  **Tipografía**: Usa `font-weight: 300` o `400` para el cuerpo de la tabla para mantener una apariencia ligera.
2.  **Iconos**: Los botones de acción se ven mejor agrupados en un `<div class="btn-group">`.
3.  **Responsive**: Asegúrate de envolver la tabla en un `<div class="table-responsive">`.
