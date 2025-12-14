<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser as PdfParser;

/**
 * Servicio para extraer información de proyectos usando IA
 */
class ProyectoIAExtractorService
{
    protected $provider;
    protected $openaiApiKey;
    protected $geminiApiKey;
    protected $openaiModel = 'gpt-4o-mini';
    protected $geminiModel = 'gemini-1.5-flash'; // Modelo rápido y gratuito de Gemini

    public function __construct()
    {
        $this->provider = config('services.ia.provider', 'openai');
        $this->openaiApiKey = config('services.openai.api_key');
        $this->geminiApiKey = config('services.gemini.api_key');
    }

    /**
     * Extrae texto de un archivo PDF o DOCX
     */
    public function extraerTextoDeArchivo($archivo): array
    {
        $extension = $archivo->getClientOriginalExtension();
        $contenido = '';

        try {
            if ($extension === 'pdf') {
                $contenido = $this->extraerTextoDePDF($archivo);
            } elseif (in_array($extension, ['doc', 'docx'])) {
                $contenido = $this->extraerTextoDeDOCX($archivo);
            } else {
                throw new \Exception('Formato de archivo no soportado. Use PDF o DOCX.');
            }

            return [
                'success' => true,
                'contenido' => $contenido,
                'extension' => $extension,
                'nombre_archivo' => $archivo->getClientOriginalName()
            ];
        } catch (\Exception $e) {
            Log::error('Error extrayendo texto de archivo: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Extrae texto de un PDF
     */
    protected function extraerTextoDePDF($archivo): string
    {
        $parser = new PdfParser();
        $pdf = $parser->parseFile($archivo->getRealPath());
        $texto = $pdf->getText();
        
        // Limpiar el texto
        $texto = preg_replace('/\s+/', ' ', $texto);
        $texto = trim($texto);
        
        return $texto;
    }

    /**
     * Extrae texto de un archivo DOCX
     */
    protected function extraerTextoDeDOCX($archivo): string
    {
        $zip = new \ZipArchive();
        $texto = '';

        if ($zip->open($archivo->getRealPath()) === true) {
            $xml = $zip->getFromName('word/document.xml');
            if ($xml) {
                $dom = new \DOMDocument();
                $dom->loadXML($xml);
                $xpath = new \DOMXPath($dom);
                $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
                
                $paragraphs = $xpath->query('//w:p');
                foreach ($paragraphs as $paragraph) {
                    $texto .= $paragraph->textContent . "\n";
                }
            }
            $zip->close();
        }

        return trim($texto);
    }

    /**
     * Analiza el texto usando IA para extraer campos del proyecto
     */
    public function analizarConIA(string $texto): array
    {
        // Validar configuración según proveedor
        if ($this->provider === 'openai' && empty($this->openaiApiKey)) {
            return [
                'success' => false,
                'error' => 'API Key de OpenAI no configurada. Configure OPENAI_API_KEY en .env'
            ];
        }

        if ($this->provider === 'gemini' && empty($this->geminiApiKey)) {
            return [
                'success' => false,
                'error' => 'API Key de Gemini no configurada. Configure GEMINI_API_KEY en .env'
            ];
        }

        if (strlen($texto) > 15000) {
            $texto = substr($texto, 0, 15000) . '...'; // Limitar para no exceder tokens
        }

        // Delegar al método específico según proveedor
        if ($this->provider === 'gemini') {
            return $this->analizarConGemini($texto);
        } else {
            return $this->analizarConOpenAI($texto);
        }
    }

    /**
     * Analiza con OpenAI GPT
     */
    protected function analizarConOpenAI(string $texto): array
    {
        $prompt = $this->construirPrompt($texto);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->openaiApiKey,
                'Content-Type' => 'application/json',
            ])->timeout(60)->post('https://api.openai.com/v1/chat/completions', [
                'model' => $this->openaiModel,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Eres un asistente experto en análisis de documentos de proyectos comunitarios. Extraes información estructurada de documentos en español.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.3,
                'response_format' => ['type' => 'json_object']
            ]);

            if ($response->successful()) {
                $resultado = $response->json();
                $contenidoIA = $resultado['choices'][0]['message']['content'];
                $datosExtraidos = json_decode($contenidoIA, true);

                return [
                    'success' => true,
                    'datos' => $this->normalizarDatos($datosExtraidos),
                    'tokens_usados' => $resultado['usage']['total_tokens'] ?? 0
                ];
            } else {
                $statusCode = $response->status();
                $errorBody = $response->json();
                
                // Manejar diferentes tipos de errores de OpenAI
                $errorMessage = match ($statusCode) {
                    429 => 'Límite de peticiones excedido. Por favor, espera unos minutos e intenta nuevamente. Si el problema persiste, verifica tu cuota de OpenAI en: https://platform.openai.com/usage',
                    401 => 'API Key inválida o no autorizada. Verifica tu OPENAI_API_KEY en el archivo .env',
                    403 => 'Acceso denegado. Verifica los permisos de tu API Key',
                    500, 502, 503 => 'El servicio de OpenAI está temporalmente no disponible. Intenta nuevamente en unos minutos',
                    default => 'Error al comunicarse con OpenAI (Código: ' . $statusCode . ')'
                };
                
                Log::error('Error en API de OpenAI', [
                    'status' => $statusCode,
                    'body' => $errorBody,
                    'message' => $errorMessage
                ]);
                
                return [
                    'success' => false,
                    'error' => $errorMessage
                ];
            }
        } catch (\Exception $e) {
            Log::error('Error al analizar con OpenAI: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Error al procesar el documento: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Analiza con Google Gemini
     */
    protected function analizarConGemini(string $texto): array
    {
        $prompt = $this->construirPrompt($texto);

        try {
            // Gemini usa la API key como parámetro de query en la v1beta (más reciente)
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . 
                   $this->geminiModel . ':generateContent?key=' . $this->geminiApiKey;

            $response = Http::timeout(60)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($url, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'topK' => 40,
                        'topP' => 0.95,
                        'maxOutputTokens' => 2048
                    ]
                ]);

            if ($response->successful()) {
                $resultado = $response->json();
                
                // Gemini tiene una estructura diferente de respuesta
                if (isset($resultado['candidates'][0]['content']['parts'][0]['text'])) {
                    $contenidoIA = $resultado['candidates'][0]['content']['parts'][0]['text'];
                    
                    // Limpiar markdown code blocks si existen
                    $contenidoIA = preg_replace('/```json\s*/', '', $contenidoIA);
                    $contenidoIA = preg_replace('/```\s*$/', '', $contenidoIA);
                    $contenidoIA = trim($contenidoIA);
                    
                    $datosExtraidos = json_decode($contenidoIA, true);

                    if (json_last_error() === JSON_ERROR_NONE) {
                        return [
                            'success' => true,
                            'datos' => $this->normalizarDatos($datosExtraidos),
                            'provider' => 'gemini',
                            'model' => $this->geminiModel
                        ];
                    } else {
                        Log::error('Error decodificando JSON de Gemini', [
                            'json_error' => json_last_error_msg(),
                            'response' => $contenidoIA
                        ]);
                        return [
                            'success' => false,
                            'error' => 'Error al decodificar respuesta de Gemini'
                        ];
                    }
                } else {
                    Log::error('Respuesta de Gemini sin contenido esperado', $resultado);
                    return [
                        'success' => false,
                        'error' => 'Respuesta inesperada de Gemini'
                    ];
                }
            } else {
                $statusCode = $response->status();
                $errorBody = $response->json();
                
                // Manejar errores de Gemini
                $errorMessage = match ($statusCode) {
                    429 => 'Límite de peticiones excedido en Gemini. Espera unos minutos e intenta nuevamente',
                    400 => 'Solicitud inválida a Gemini. Verifica el formato del documento',
                    401, 403 => 'API Key de Gemini inválida o sin permisos. Verifica GEMINI_API_KEY en .env',
                    500, 502, 503 => 'Servicio de Gemini temporalmente no disponible. Intenta nuevamente',
                    default => 'Error al comunicarse con Gemini (Código: ' . $statusCode . ')'
                };
                
                Log::error('Error en API de Gemini', [
                    'status' => $statusCode,
                    'body' => $errorBody,
                    'message' => $errorMessage
                ]);
                
                return [
                    'success' => false,
                    'error' => $errorMessage
                ];
            }
        } catch (\Exception $e) {
            Log::error('Error al analizar con Gemini: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Error al procesar el documento con Gemini: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Construye el prompt para la IA
     */
    protected function construirPrompt(string $texto): string
    {
        return <<<PROMPT
Analiza el siguiente documento de proyecto comunitario y extrae la siguiente información en formato JSON.

Si algún campo no está presente en el documento, retorna null para ese campo.

Campos a extraer:
- titulo: Título del proyecto (string, máximo 255 caracteres)
- descripcion: Descripción detallada del proyecto (string)
- objetivo: Objetivos del proyecto (string)
- ubicacion: Ubicación física o dirección (string)
- presupuesto_estimado: Presupuesto en número (sin puntos, comas ni símbolos de moneda)
- fecha_inicio: Fecha de inicio en formato YYYY-MM-DD
- fecha_fin_estimada: Fecha estimada de finalización en formato YYYY-MM-DD
- beneficiarios_estimados: Número de beneficiarios (entero)
- responsable_nombre: Nombre del responsable del proyecto (string)
- responsable_contacto: Teléfono o email del responsable (string)
- estado: Estado del proyecto (uno de: "planificacion", "aprobado", "en_ejecucion", "pausado", "completado", "cancelado")
- prioridad: Prioridad del proyecto (uno de: "baja", "media", "alta", "critica")
- categorias_sugeridas: Array de categorías que mejor describan el proyecto. 
  Opciones: ["Infraestructura", "Educación", "Salud", "Medio Ambiente", "Deporte y Recreación", 
            "Cultura", "Seguridad", "Servicios Públicos", "Desarrollo Económico", "Tecnología"]

DOCUMENTO:
{$texto}

Responde ÚNICAMENTE con un JSON válido con la estructura solicitada. No incluyas explicaciones adicionales.
PROMPT;
    }

    /**
     * Normaliza y valida los datos extraídos
     */
    protected function normalizarDatos(array $datos): array
    {
        return [
            'titulo' => $this->limpiarTexto($datos['titulo'] ?? null, 255),
            'descripcion' => $this->limpiarTexto($datos['descripcion'] ?? null),
            'objetivo' => $this->limpiarTexto($datos['objetivo'] ?? null),
            'ubicacion' => $this->limpiarTexto($datos['ubicacion'] ?? null),
            'presupuesto_estimado' => $this->normalizarNumero($datos['presupuesto_estimado'] ?? null),
            'fecha_inicio' => $this->validarFecha($datos['fecha_inicio'] ?? null),
            'fecha_fin_estimada' => $this->validarFecha($datos['fecha_fin_estimada'] ?? null),
            'beneficiarios_estimados' => $this->normalizarEntero($datos['beneficiarios_estimados'] ?? null),
            'responsable_nombre' => $this->limpiarTexto($datos['responsable_nombre'] ?? null, 255),
            'responsable_contacto' => $this->limpiarTexto($datos['responsable_contacto'] ?? null, 255),
            'estado' => $this->validarEstado($datos['estado'] ?? null),
            'prioridad' => $this->validarPrioridad($datos['prioridad'] ?? null),
            'categorias_sugeridas' => $datos['categorias_sugeridas'] ?? [],
        ];
    }

    /**
     * Limpia texto y limita longitud
     */
    protected function limpiarTexto(?string $texto, ?int $maxLength = null): ?string
    {
        if (empty($texto)) {
            return null;
        }

        $texto = trim($texto);
        
        if ($maxLength && strlen($texto) > $maxLength) {
            $texto = substr($texto, 0, $maxLength);
        }

        return $texto;
    }

    /**
     * Normaliza un número eliminando formato
     */
    protected function normalizarNumero($valor): ?float
    {
        if (empty($valor)) {
            return null;
        }

        // Eliminar todo excepto números, puntos y comas
        $valor = preg_replace('/[^0-9.,]/', '', (string)$valor);
        // Reemplazar coma por punto
        $valor = str_replace(',', '.', $valor);
        
        return is_numeric($valor) ? (float)$valor : null;
    }

    /**
     * Normaliza un entero
     */
    protected function normalizarEntero($valor): ?int
    {
        if (empty($valor)) {
            return null;
        }

        $valor = preg_replace('/[^0-9]/', '', (string)$valor);
        
        return is_numeric($valor) ? (int)$valor : null;
    }

    /**
     * Valida formato de fecha
     */
    protected function validarFecha(?string $fecha): ?string
    {
        if (empty($fecha)) {
            return null;
        }

        try {
            $fechaObj = new \DateTime($fecha);
            return $fechaObj->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Valida estado del proyecto
     */
    protected function validarEstado(?string $estado): string
    {
        $estadosValidos = ['planificacion', 'aprobado', 'en_ejecucion', 'pausado', 'completado', 'cancelado'];
        
        if (empty($estado)) {
            return 'planificacion';
        }

        $estado = strtolower(trim($estado));
        
        return in_array($estado, $estadosValidos) ? $estado : 'planificacion';
    }

    /**
     * Valida prioridad del proyecto
     */
    protected function validarPrioridad(?string $prioridad): string
    {
        $prioridadesValidas = ['baja', 'media', 'alta', 'critica'];
        
        if (empty($prioridad)) {
            return 'media';
        }

        $prioridad = strtolower(trim($prioridad));
        
        return in_array($prioridad, $prioridadesValidas) ? $prioridad : 'media';
    }

    /**
     * Proceso completo: extraer y analizar
     */
    public function procesarArchivo($archivo): array
    {
        // Paso 1: Extraer texto
        $extraccion = $this->extraerTextoDeArchivo($archivo);
        
        if (!$extraccion['success']) {
            return $extraccion;
        }

        // Paso 2: Analizar con IA
        $analisis = $this->analizarConIA($extraccion['contenido']);
        
        if (!$analisis['success']) {
            return $analisis;
        }

        // Agregar información del archivo
        $analisis['nombre_archivo'] = $extraccion['nombre_archivo'];
        $analisis['extension'] = $extraccion['extension'];

        return $analisis;
    }
}
