# Plan de Implementación: Análisis Predictivo de Calidad de Vida

## 1. Objetivo
Predecir el **Índice de Calidad de Vida (ICV)** futuro de un ciudadano basándose en sus condiciones actuales y patrones históricos en 5 dimensiones clave:
1.  **Salud**
2.  **Vivienda**
3.  **Educación**
4.  **Alimentación**
5.  **Empleo**

## 2. Arquitectura de la Solución

Utilizaremos una arquitectura híbrida **Laravel + Python**:

*   **Laravel (Backend):** Gestiona los datos, la interfaz de usuario y orquesta la ejecución del modelo.
*   **MySQL (Database):** Almacena los datos transaccionales y los "Snapshots" (fotos históricas) necesarios para el entrenamiento.
*   **Python (ML Engine):** Ejecuta el algoritmo de predicción (usando librerías como `scikit-learn` y `pandas`). Recibe datos JSON de Laravel y devuelve la predicción.

## 3. Fases de Implementación

### Fase 1: Preparación de Datos (Data Warehousing)
Para predecir el futuro, necesitamos entender el pasado.
*   **Acción:** Crear una tabla `gup_analytics_snapshots`.
*   **Función:** Guardar mensualmente (o cada vez que haya cambios drásticos) el estado de las 5 dimensiones de cada ciudadano.
*   **Estructura:** `id_ciudadano`, `score_salud`, `score_vivienda`, `score_educacion`, `score_alimentacion`, `score_empleo`, `fecha_corte`.

### Fase 2: Mapeo de Dimensiones
Debemos traducir las respuestas de la encuesta (`gup_dt_datos_ciudadanos`) a las 5 dimensiones.
*   **Acción:** Crear una configuración (tabla o archivo config) que agrupe los `tipos_dato` en estas 5 categorías.
    *   *Ejemplo:* "Material Paredes" -> **Vivienda**. "Nivel Escolaridad" -> **Educación**.

### Fase 3: Motor de Predicción (Python)
Implementar el script que procesa la lógica predictiva.
*   **Algoritmo Propuesto:** **Random Forest Regressor** (Bosque Aleatorio).
    *   *Por qué:* Es excelente manejando datos categóricos y numéricos mixtos, y nos permite ver la "importancia de las variables" (qué afecta más la calidad de vida).
*   **Input:** Vector de características actuales del ciudadano.
*   **Output:**
    1.  **Score Predicho:** Valor numérico (0-100) proyectado a 6 meses.
    2.  **Tendencia:** (Mejorando, Estable, Deteriorando).
    3.  **Factor Crítico:** Cuál de las 5 dimensiones está afectando más negativamente la predicción.

### Fase 4: Integración y Visualización
*   **Servicio Laravel:** `PredictiveAnalysisService` que llame al script de Python usando `Process`.
*   **Vista:** Mostrar un gráfico de radar comparando el "Estado Actual" vs "Proyección Futura".

---

## 4. Detalle de las 5 Dimensiones (Variables Predictoras)

Para entrenar el modelo, normalizaremos los datos en estas escalas:

1.  **Salud:**
    *   Afiliación a salud (Contributivo/Subsidiado/Ninguno).
    *   Discapacidades registradas.
    *   Acceso a servicios de urgencia.

2.  **Vivienda:**
    *   Material de pisos y paredes.
    *   Hacinamiento (Personas vs Habitaciones).
    *   Servicios públicos (Agua, Luz, Alcantarillado).

3.  **Educación:**
    *   Nivel educativo máximo alcanzado.
    *   Asistencia escolar actual (para menores).
    *   Analfabetismo.

4.  **Alimentación:**
    *   Número de comidas al día.
    *   Acceso a fuentes de alimentos.

5.  **Empleo:**
    *   Situación laboral (Empleado, Desempleado, Informal).
    *   Nivel de ingresos (SMLV).
    *   Tipo de contrato.

## 5. Flujo de Trabajo (Roadmap)

1.  [ ] **BD:** Crear migración para `gup_analytics_snapshots`.
2.  [ ] **Backend:** Crear Seeder/Comando para generar datos históricos simulados (necesario para que el modelo tenga algo que aprender inicialmente).
3.  [ ] **Python:** Crear script `predict_quality.py` en la carpeta `/python_scripts`.
4.  [ ] **Backend:** Crear `PredictiveService` para conectar PHP con Python.
5.  [ ] **Frontend:** Crear vista de "Análisis Predictivo" en el módulo de Bienestar.
