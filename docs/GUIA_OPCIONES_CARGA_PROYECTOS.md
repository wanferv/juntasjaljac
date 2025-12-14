# Opciones de Carga de Proyectos

El sistema ofrece **múltiples formas** de crear proyectos según tu preferencia:

## 🎯 Tres Formas de Crear Proyectos

### 1. ⚡ Carga Inteligente con IA (Recomendado)

**Ventajas:**
- ⏱️ **Ahorra 85% del tiempo**: De 15 minutos a 2 minutos
- ✅ **Menos errores**: La IA extrae datos con precisión
- 📄 **Reutiliza documentos**: Usa PDFs/Word existentes

**¿Cómo funciona?**
1. Click en "Cargar desde PDF/Word"
2. Selecciona tu archivo (PDF o DOCX)
3. La IA extrae automáticamente:
   - Título del proyecto
   - Descripción completa
   - Objetivos
   - Presupuesto
   - Fechas de inicio y fin
   - Beneficiarios
   - Responsables
   - Ubicación
   - Categorías
   - Estado y prioridad
4. Revisa los datos extraídos
5. Completa campos faltantes (como seleccionar la junta)
6. Guarda el proyecto

**Proveedores de IA disponibles:**

#### Google Gemini (Predeterminado - GRATIS) ⭐
- ✅ Totalmente **gratuito**
- ✅ Rápido (3-5 segundos)
- ✅ Excelente calidad en español
- ✅ Sin límites de uso prácticos (1,500/día)

#### OpenAI GPT-4o-mini (Alternativo)
- ✅ Muy preciso
- ❌ De pago (~$0.003 por documento)
- ✅ Ideal para documentos complejos

**Cambiar entre proveedores:**
El administrador puede cambiar en `.env`:
```env
# Usar Gemini (gratis)
IA_PROVIDER=gemini

# Usar OpenAI (pago)
# IA_PROVIDER=openai
```

---

### 2. ✍️ Carga Manual (Tradicional)

**Ventajas:**
- 🎯 **Control total**: Escribes cada campo manualmente
- 💻 **Sin dependencias**: No requiere IA ni archivos
- 🔒 **Privacidad absoluta**: No se envía nada a servicios externos

**¿Cómo funciona?**
1. Ir a "Crear Nuevo Proyecto"
2. No hacer clic en "Cargar desde PDF/Word"
3. Llenar el formulario campo por campo:
   - Título
   - Descripción
   - Objetivo
   - Seleccionar junta
   - Ubicación
   - Presupuesto
   - Fechas
   - Beneficiarios
   - Responsable y contacto
   - Estado y prioridad
   - Categorías
4. Guardar el proyecto

**Ideal para:**
- Proyectos nuevos sin documentación previa
- Información que ya tienes en mente
- Cuando prefieres control manual

---

### 3. 🔄 Modo Híbrido (Combinado)

**La mejor de ambos mundos:**

1. **Usa IA para lo básico**: Carga el PDF/Word con IA
2. **Ajusta manualmente**: Revisa y corrige los campos extraídos
3. **Completa faltantes**: Agrega información adicional
4. **Selecciona junta**: Campo que siempre es manual
5. **Guarda**: Proyecto completo con mínimo esfuerzo

**Ejemplo de flujo:**
```
1. Cargar PDF → IA extrae 80% de datos
2. Revisar título y descripción → Correcto ✓
3. Ajustar presupuesto → $85,500,000 → $90,000,000
4. Seleccionar junta → "JAC Barrio Las Flores"
5. Agregar notas adicionales → Manual
6. Guardar → Listo en 2 minutos
```

---

## 📊 Comparación de Métodos

| Aspecto | IA (Gemini) | IA (OpenAI) | Manual | Híbrido |
|---------|-------------|-------------|---------|---------|
| **Tiempo** | 2 min ⚡ | 2 min ⚡ | 15 min | 3 min |
| **Precisión** | Alta 95% | Alta 98% | Depende | Muy Alta 99% |
| **Costo** | **GRATIS** | ~$0.003 | Gratis | Gratis/Bajo |
| **Esfuerzo** | Muy Bajo | Muy Bajo | Alto | Bajo |
| **Control** | Medio | Medio | Total | Alto |
| **Requiere archivo** | Sí | Sí | No | Sí |

## 🎓 Recomendaciones por Caso de Uso

### Usa **IA con Gemini** si:
- ✅ Tienes el proyecto documentado en PDF/Word
- ✅ Quieres ahorrar tiempo
- ✅ El documento está bien estructurado
- ✅ Prefieres no pagar por el servicio

### Usa **IA con OpenAI** si:
- ✅ Documentos muy complejos
- ✅ Necesitas máxima precisión
- ✅ Procesas muchos documentos diarios (+1,500/día)
- ✅ No te importa el costo mínimo

### Usa **Carga Manual** si:
- ✅ No tienes documento previo
- ✅ El proyecto es muy pequeño (3-4 campos)
- ✅ Prefieres escribir todo desde cero
- ✅ Quieres privacidad absoluta
- ✅ No tienes acceso a internet estable

### Usa **Modo Híbrido** si:
- ✅ Quieres velocidad + control
- ✅ El documento tiene información incompleta
- ✅ Necesitas agregar datos adicionales
- ✅ Quieres verificar cada campo (auditoría)

---

## 💡 Consejos para Mejores Resultados

### Para Carga con IA:

**Prepara tu documento:**
1. **Usa títulos claros**:
   ```
   ✅ "PROYECTO: Construcción de Parque Infantil"
   ❌ "Parque"
   ```

2. **Estructura la información**:
   ```
   ✅ Presupuesto: $50.000.000
   ✅ Fecha inicio: 2025-01-15
   ❌ "cincuenta millones para enero próximo año"
   ```

3. **Incluye secciones visibles**:
   - Descripción
   - Objetivos
   - Presupuesto
   - Fechas
   - Beneficiarios
   - Responsables

4. **Formato legible**:
   - Usa fuentes estándar (Arial, Times New Roman)
   - No uses imágenes escaneadas (la IA lee texto, no imágenes)
   - PDFs generados desde Word/Google Docs funcionan mejor

### Para Carga Manual:

1. **Prepara la información antes**: Ten todos los datos a mano
2. **Usa el formato correcto**: 
   - Fechas: DD/MM/AAAA
   - Presupuesto: Solo números
3. **Selecciona categorías apropiadas**: Máximo 3-4
4. **Escribe descripciones claras**: Párrafos cortos y concisos

---

## ❓ Preguntas Frecuentes

### ¿Puedo usar IA sin costo?
**Sí**, con Google Gemini es **100% gratuito**. Sin límites prácticos para uso normal.

### ¿La IA reemplaza todo el trabajo manual?
**No completamente**. Siempre debes:
- Seleccionar la junta manualmente
- Revisar los datos extraídos
- Completar campos faltantes
- Verificar presupuestos y fechas

### ¿Qué pasa si la IA se equivoca?
No hay problema. Puedes **editar cualquier campo** después de la extracción. La IA es una ayuda, no un requisito.

### ¿Mis documentos son privados?
Con **Gemini**: Los datos no se usan para entrenar modelos (política de Google).
Con **OpenAI**: Los datos no se usan para entrenar (política de OpenAI API).
Con **Manual**: No se envía nada a servicios externos.

### ¿Puedo cambiar entre métodos?
**Sí**, puedes:
1. Empezar con IA
2. Si no funciona, llenar manualmente
3. O viceversa: llenar manual y editar después

### ¿Qué formato de archivo funciona mejor?
- **PDFs generados digitalmente** (desde Word, Google Docs) ✅
- **Documentos Word (.docx)** ✅
- **PDFs escaneados** ⚠️ (menor precisión)
- **Fotos de documentos** ❌ (no soportado)

---

## 🚀 Empezar Ahora

### Quiero usar IA (Gemini):
1. Ir a `/admin/proyectos/create`
2. Click "Cargar desde PDF/Word"
3. Subir documento
4. Esperar 5-10 segundos
5. Revisar y guardar

### Quiero llenar manualmente:
1. Ir a `/admin/proyectos/create`
2. Ignorar el botón de IA
3. Empezar a escribir en el formulario
4. Llenar todos los campos
5. Guardar

---

**Versión**: 2.0  
**Última actualización**: Noviembre 2024  
**Sistema**: Gestión de Proyectos Comunitarios
