# Manual de Usuario y Técnico: Módulo de Análisis Predictivo

## 1. Descripción General

El módulo de **Análisis Predictivo** es una herramienta avanzada diseñada para proyectar el Índice de Calidad de Vida (ICV) de los ciudadanos. Utiliza técnicas de Inteligencia Artificial (Machine Learning) para analizar el historial de datos de cada ciudadano y predecir su evolución futura en 5 dimensiones clave.

### Dimensiones Analizadas
1.  **Salud**: Acceso a servicios, estado físico, etc.
2.  **Vivienda**: Calidad de la estructura, servicios públicos.
3.  **Educación**: Nivel de escolaridad, asistencia.
4.  **Alimentación**: Seguridad alimentaria.
5.  **Empleo**: Situación laboral e ingresos.

## 2. Cómo Utilizar el Módulo

### Acceso
1.  Ingrese al sistema con sus credenciales.
2.  En el menú lateral izquierdo, busque la opción **"Análisis Predictivo"** (icono de cerebro).

### Ejecución de Predicciones
1.  Al ingresar a la vista, verá un panel de control llamado "Motor de Predicción".
2.  Haga clic en el botón **"Ejecutar Análisis (Muestra Aleatoria)"**.
    *   *Nota:* En esta versión, el sistema selecciona automáticamente una muestra de ciudadanos que tengan historial de datos suficiente.
3.  El sistema procesará la información (esto puede tomar unos segundos mientras se ejecuta el motor de Python).
4.  Los resultados aparecerán en una tabla detallada.

### Interpretación de Resultados
*   **ICV Total**: Es el puntaje global de calidad de vida (0 a 100).
    *   <span style="color:green">Verde (> 70)</span>: Calidad de vida alta.
    *   <span style="color:orange">Amarillo (40 - 70)</span>: Calidad de vida media/riesgo moderado.
    *   <span style="color:red">Rojo (< 40)</span>: Situación crítica.
*   **Tendencia**: Indica si la proyección muestra una mejora o deterioro respecto al mes anterior.
    *   **MEJORA**: El ciudadano está progresando.
    *   **ESTABLE**: No hay cambios significativos.
    *   **DETERIORO**: Se alerta sobre una posible caída en la calidad de vida.

## 3. Funcionamiento Técnico (Para Desarrolladores)

### Arquitectura Híbrida
El sistema combina la robustez de **Laravel (PHP)** para la gestión de datos y la potencia de **Python** para el análisis de datos.

1.  **Base de Datos (MySQL)**:
    *   Tabla `gup_analytics_snapshots`: Almacena "fotos" mensuales del estado de cada ciudadano.
    *   Seeder `AnalyticsSnapshotSeeder`: Genera datos históricos simulados para pruebas.

2.  **Backend (Laravel)**:
    *   `AnalyticsService`: Orquesta el proceso. Extrae los datos históricos de la BD y los formatea como JSON.
    *   `Process::run()`: Ejecuta el script de Python pasando el JSON como entrada estándar (stdin).
    *   `AnalyticsController`: Expone la funcionalidad vía API REST (`POST /api/v1/analytics/predict`).

3.  **Motor de IA (Python)**:
    *   Ubicación: `analytics/predict_icv.py`.
    *   Librerías: `pandas` (manipulación de datos), `scikit-learn` (algoritmos de ML).
    *   Algoritmo: **Regresión Lineal**. Se ajusta una línea de tendencia a los datos históricos de cada dimensión para proyectar el valor del mes siguiente (`t+1`).

### Flujo de Datos
1.  **Frontend (Blade + Alpine.js)** solicita predicción.
2.  **Laravel** consulta `gup_analytics_snapshots`.
3.  **Laravel** invoca `python predict_icv.py` con los datos.
4.  **Python** entrena un modelo por cada ciudadano y dimensión "al vuelo".
5.  **Python** retorna JSON con predicciones.
6.  **Laravel** devuelve la respuesta al Frontend.

### Requisitos del Servidor
*   Python 3.x instalado y accesible en el PATH (o en `analytics/venv`).
*   Librerías Python instaladas: `pip install -r analytics/requirements.txt`.
