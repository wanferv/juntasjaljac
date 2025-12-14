# Configuración de IA - Dual Provider (OpenAI y Gemini)

## Resumen de Cambios

Se ha actualizado el sistema para soportar **dos proveedores de IA**:
- **Google Gemini** (Recomendado - Gratuito)
- **OpenAI GPT** (De pago)

## Configuración

### 1. Variables de Entorno (.env)

```env
# Seleccionar proveedor: "gemini" o "openai"
IA_PROVIDER=gemini

# Google Gemini (GRATIS)
GEMINI_API_KEY=AIzaSyBzsQWS_qyhklsiB17p8caQdSotly_JDT0

# OpenAI (De pago)
OPENAI_API_KEY=sk-proj-tu-key-aqui
OPENAI_ORGANIZATION=
```

### 2. Cambiar entre Proveedores

Para usar **Gemini** (gratis):
```env
IA_PROVIDER=gemini
```

Para usar **OpenAI** (pago):
```env
IA_PROVIDER=openai
```

Después de cambiar, ejecutar:
```bash
php artisan config:clear
php artisan cache:clear
```

## Comparativa de Proveedores

| Característica | Gemini 1.5 Flash | GPT-4o-mini |
|----------------|------------------|-------------|
| **Costo** | **GRATIS** ⭐ | ~$0.003/doc |
| **Velocidad** | Muy rápido | Rápido |
| **Precisión** | Excelente | Excelente |
| **Límites** | 15 req/min | Según cuota |
| **Idioma ES** | Excelente | Excelente |
| **Recomendado para** | Uso general | Docs complejos |

## Obtener API Keys

### Google Gemini (GRATIS)

1. Ir a https://makersuite.google.com/app/apikey
2. Click "Get API Key" o "Crear clave de API"
3. Seleccionar proyecto de Google Cloud
4. Copiar la key generada
5. Pegar en `.env` como `GEMINI_API_KEY`

**Límites gratuitos:**
- 15 peticiones por minuto
- 1,500 peticiones por día
- Sin cargo alguno

### OpenAI

1. Ir a https://platform.openai.com/api-keys
2. Iniciar sesión o crear cuenta
3. Click "Create new secret key"
4. Copiar la key (empieza con `sk-`)
5. Pegar en `.env` como `OPENAI_API_KEY`

**Costos:**
- $0.15 / 1M tokens input
- $0.60 / 1M tokens output
- ~$0.003 - $0.005 por documento

## Uso

La funcionalidad funciona **exactamente igual** independientemente del proveedor. El usuario no nota diferencia:

1. Subir PDF/DOCX
2. Click "Extraer Información"
3. Formulario se llena automáticamente

El sistema usa automáticamente el proveedor configurado en `IA_PROVIDER`.

## Recomendación

💡 **Empieza con Gemini** - Es gratis, rápido y excelente calidad. Solo cambia a OpenAI si:
- Necesitas procesar +1,500 documentos por día
- Documentos extremadamente complejos
- Necesitas features específicas de GPT-4

## Manejo de Errores

El sistema maneja errores específicos de cada proveedor:

**Gemini:**
- 429: Límite de peticiones excedido (espera 1 minuto)
- 400: Documento inválido
- 401/403: API Key inválida

**OpenAI:**
- 429: Cuota excedida o límite de rate
- 401: API Key inválida
- 500: Servicio no disponible

## Testing

Probar con el documento de ejemplo:
```bash
# El PDF ya está generado
docs/EJEMPLO_PROYECTO_PRUEBA.pdf
```

1. Ir a `/admin/proyectos/create`
2. Click "Cargar desde PDF/Word"
3. Subir el PDF de ejemplo
4. Verificar extracción correcta

## Troubleshooting

### Error: "API Key de Gemini no configurada"
```bash
# Verificar en .env
GEMINI_API_KEY=AIzaSy...

# Limpiar cache
php artisan config:clear
```

### Error: "Límite de peticiones excedido"
- **Gemini**: Espera 1 minuto (15 req/min)
- **OpenAI**: Verifica cuota en platform.openai.com/usage

### Cambiar de proveedor
```env
# En .env, cambiar:
IA_PROVIDER=gemini  # o "openai"
```
```bash
php artisan config:clear
```

## Logs

Los errores se registran en `storage/logs/laravel.log`:
- Errores de API
- Respuestas inesperadas
- Problemas de JSON
- Timeouts

## Archivos Modificados

- `app/Services/ProyectoIAExtractorService.php` - Lógica dual provider
- `config/services.php` - Configuración de proveedores
- `.env` - Variables de entorno
- `.env.example` - Documentación

## Costos Mensuales Estimados

**Con Gemini (100% gratis):**
- 0-1,500 docs/día: **$0 USD** 🎉

**Con OpenAI:**
- 100 docs/mes: ~$0.50 USD
- 1,000 docs/mes: ~$5.00 USD
- 10,000 docs/mes: ~$50.00 USD

---

**Fecha**: Noviembre 2024  
**Versión**: 2.0 (Dual Provider)
