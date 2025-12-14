# Instalación de dependencias para extracción de texto

## 1. Instalar paquete para lectura de PDF
composer require smalot/pdfparser

## 2. Configurar API Key de OpenAI en .env
Agregar la siguiente línea al archivo .env:

```env
OPENAI_API_KEY=sk-tu-api-key-aqui
```

## 3. Agregar configuración en config/services.php
Ya está configurado en el código del servicio.

## Alternativa sin OpenAI (extracción básica sin IA)

Si no se desea usar OpenAI, se puede implementar extracción básica:
- Buscar patrones en el texto
- Usar expresiones regulares
- Heurísticas para identificar campos

## Costo estimado de uso de OpenAI

Modelo: gpt-4o-mini
- Entrada: $0.150 por 1M tokens
- Salida: $0.600 por 1M tokens

Documento promedio: ~1000-3000 tokens
Costo por documento: ~$0.002 - $0.005 USD (muy económico)
