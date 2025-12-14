<?php

namespace App\Services;

use App\Models\ProyectoComunitario;
use App\Models\EvaluacionIa;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EvaluacionIaService
{
    protected $apiKey;
    // Usamos gemini-flash-latest que es el alias estable para el modelo Flash actual
    protected $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent';

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    public function evaluarProyecto(ProyectoComunitario $proyecto)
    {
        if (!$this->apiKey) {
            throw new \Exception('API Key de Gemini no configurada.');
        }

        $prompt = $this->construirPrompt($proyecto);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'topK' => 40,
                    'topP' => 0.95,
                    'maxOutputTokens' => 2048,
                ]
            ]);

            if ($response->failed()) {
                Log::error('Error Gemini API: ' . $response->body());
                throw new \Exception('Error al comunicarse con el servicio de IA.');
            }

            $data = $response->json();
            $textoGenerado = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
            
            // Limpiar el texto generado para obtener solo el JSON si la IA incluye markdown
            $textoGenerado = $this->limpiarJson($textoGenerado);
            
            $analisis = json_decode($textoGenerado, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Error decodificando JSON de IA: ' . $textoGenerado);
                throw new \Exception('La IA no devolvió un formato válido.');
            }

            return $this->guardarEvaluacion($proyecto, $analisis);

        } catch (\Exception $e) {
            Log::error('Excepción en EvaluacionIaService: ' . $e->getMessage());
            throw $e;
        }
    }

    protected function construirPrompt(ProyectoComunitario $proyecto)
    {
        return "Actúa como un experto evaluador de proyectos sociales y comunitarios. Analiza el siguiente proyecto y devuelve un análisis en formato JSON estricto.

        Datos del Proyecto:
        - Título: {$proyecto->titulo}
        - Descripción: {$proyecto->descripcion}
        - Objetivo: {$proyecto->objetivo}
        - Presupuesto Estimado: {$proyecto->presupuesto_estimado}
        - Beneficiarios Estimados: {$proyecto->beneficiarios_estimados}

        Tu tarea es evaluar:
        1. Viabilidad Técnica y Financiera.
        2. Impacto Social.
        3. Coherencia del Presupuesto.
        4. Recomendación de Priorización (Alta, Media, Baja).

        Debes responder ÚNICAMENTE con un objeto JSON con la siguiente estructura (sin bloques de código markdown):
        {
            \"puntaje_viabilidad\": (número entero de 0 a 100),
            \"analisis_viabilidad\": \"(texto breve explicando la viabilidad)\",
            \"impacto_social\": \"(texto breve explicando el impacto)\",
            \"analisis_financiero\": \"(texto breve sobre el presupuesto)\",
            \"recomendacion\": \"(Alta, Media o Baja)\"
        }";
    }

    protected function limpiarJson($texto)
    {
        // Eliminar bloques de código markdown ```json ... ```
        $texto = preg_replace('/^```json\s*/', '', $texto);
        $texto = preg_replace('/^```\s*/', '', $texto);
        $texto = preg_replace('/\s*```$/', '', $texto);
        return trim($texto);
    }

    protected function guardarEvaluacion(ProyectoComunitario $proyecto, array $analisis)
    {
        return EvaluacionIa::updateOrCreate(
            ['id_proyecto' => $proyecto->id],
            [
                'puntaje_viabilidad' => $analisis['puntaje_viabilidad'] ?? 0,
                'analisis_viabilidad' => $analisis['analisis_viabilidad'] ?? 'Sin análisis',
                'impacto_social' => $analisis['impacto_social'] ?? 'Sin análisis',
                'analisis_financiero' => $analisis['analisis_financiero'] ?? 'Sin análisis',
                'recomendacion' => $analisis['recomendacion'] ?? 'Baja',
                'tokens_usados' => 0 // Gemini no siempre devuelve tokens en la respuesta estándar gratuita
            ]
        );
    }
}
