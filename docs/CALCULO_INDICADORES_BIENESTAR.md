# Documentación Técnica: Módulo de Indicadores de Bienestar y Calidad de Vida

## 1. Introducción
El módulo de **Indicadores de Bienestar** tiene como objetivo medir y visualizar el nivel de vulnerabilidad o privación de los ciudadanos registrados en el sistema. Esta medición se realiza a través de un análisis cuantitativo de los datos socioeconómicos recolectados (encuestas, caracterizaciones, etc.).

El sistema asigna un **Puntaje de Privación** a cada ciudadano, el cual determina su **Nivel de Riesgo**.

---

## 2. Cálculo del Indicador de Privación

El núcleo del módulo es el cálculo del "Indicador de Privación". Este no es un valor estático almacenado en la tabla del ciudadano, sino un cálculo dinámico basado en las respuestas proporcionadas en su caracterización socioeconómica.

### 2.1. Estructura de Datos
El cálculo se basa en la relación entre las siguientes entidades:

1.  **Ciudadano** (`gup_ciudadanos`): La persona evaluada.
2.  **Datos del Ciudadano** (`gup_dt_datos_ciudadanos`): Registros de las respuestas del ciudadano a diferentes variables (ej. Material de la vivienda, Acceso a agua, Nivel educativo).
3.  **Opciones de Respuesta** (`gup_dt_opciones_tipos_datos_ciudadanos`): Las posibles respuestas para cada variable. Cada opción tiene un valor numérico llamado **`ponderacion`**.

### 2.2. Fórmula de Cálculo
El puntaje total de un ciudadano es la **suma aritmética** de las ponderaciones de todas las opciones seleccionadas en sus datos registrados.

$$
PuntajeTotal = \sum_{i=1}^{n} Ponderacion(OpcionSeleccionada_i)
$$

**Donde:**
*   $n$ es el número total de variables socioeconómicas registradas para el ciudadano.
*   $Ponderacion$ es el valor numérico asignado a la respuesta específica.

**Ejemplo Práctico:**
Supongamos que se evalúan 3 variables:

| Variable | Respuesta del Ciudadano | Ponderación |
| :--- | :--- | :---: |
| Material Paredes | Bloque/Ladrillo (Buen estado) | 0 |
| Acceso a Agua | Acueducto veredal (Regular) | 5 |
| Nivel Educativo | Primaria incompleta (Vulnerabilidad) | 10 |
| **TOTAL** | **Puntaje de Privación** | **15** |

> **Nota:** Un puntaje de **0** indica condiciones óptimas (sin privaciones registradas). A mayor puntaje, mayor es el nivel de privación o vulnerabilidad detectado.

---

## 3. Clasificación de Niveles de Riesgo

Una vez calculado el puntaje total, el sistema clasifica al ciudadano en uno de tres niveles de riesgo. Estos umbrales están definidos en la lógica del negocio (`BienestarService`).

| Rango de Puntaje | Nivel de Riesgo | Etiqueta Visual | Color del Sistema | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| **0 - 10** | Bajo | Bienestar Alto | <span style="color:green">Verde (Success)</span> | El ciudadano tiene condiciones de vida favorables con pocas o ninguna privación significativa. |
| **11 - 30** | Medio | Riesgo Moderado | <span style="color:orange">Amarillo (Warning)</span> | El ciudadano presenta algunas carencias que requieren atención, pero no está en situación crítica. |
| **> 30** | Alto | Riesgo Alto | <span style="color:red">Rojo (Danger)</span> | El ciudadano se encuentra en situación de alta vulnerabilidad y requiere atención prioritaria. |

---

## 4. Listados y Filtros

El módulo presenta un listado paginado de ciudadanos, ordenados por defecto de **mayor a menor riesgo** (descendente por puntaje de privación). Esto asegura que los casos más críticos aparezcan primero.

### 4.1. Lógica de Filtrado

El sistema aplica filtros en cascada para determinar qué ciudadanos se muestran:

1.  **Filtro de Permisos (Seguridad):**
    *   **Usuario con permiso `viewall`:** Puede ver ciudadanos de cualquier Junta. Si selecciona una Junta específica en el filtro, se muestran solo los ciudadanos de esa Junta.
    *   **Usuario sin permiso `viewall`:** El sistema fuerza automáticamente el filtro para mostrar **solo** los ciudadanos asociados a la Junta que el usuario tiene activa en su sesión.

2.  **Filtro Geográfico (Junta):**
    *   Al filtrar por una Junta, el sistema busca ciudadanos cuya ubicación coincida con la jurisdicción de la Junta.
    *   Criterio: `id_barrio` del ciudadano = `id_barrio` de la Junta **O** `id_vereda` del ciudadano = `id_vereda` de la Junta.

3.  **Filtro de Búsqueda:**
    *   Busca coincidencias parciales en: `numero_identificacion`, `1er_nombre` o `1er_apellido`.

---

## 5. Aspectos Técnicos Relevantes

*   **Cálculo en Base de Datos:** Para garantizar el rendimiento con grandes volúmenes de datos, el cálculo de la suma de ponderaciones se realiza directamente en la consulta SQL mediante una subquery, evitando traer todos los registros a la memoria de la aplicación para sumarlos.
*   **Actualización en Tiempo Real:** Dado que el cálculo es dinámico, cualquier cambio en la ficha de caracterización de un ciudadano (ej. actualizar su nivel educativo) se refleja inmediatamente en su indicador de bienestar sin necesidad de procesos batch nocturnos.
