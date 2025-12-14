<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Request para guardar ubicación de oferta
 * 
 * Valida datos de puntos geográficos y áreas (círculos, polígonos, rectángulos)
 */
class StoreUbicacionRequest extends FormRequest
{
    /**
     * Determinar si el usuario está autorizado para hacer esta solicitud
     */
    public function authorize(): bool
    {
        return true; // La autorización se maneja en el controlador
    }

    /**
     * Reglas de validación
     */
    public function rules(): array
    {
        return [
            'tipo' => 'required|in:punto,area',
            
            // Validación para puntos
            'punto' => 'required_if:tipo,punto|array',
            'punto.latitud' => 'required_if:tipo,punto|numeric|between:-90,90',
            'punto.longitud' => 'required_if:tipo,punto|numeric|between:-180,180',
            
            // Validación para áreas
            'area' => 'required_if:tipo,area|array',
            'area.tipo' => 'required_if:tipo,area|in:circulo,poligono,rectangulo',
            'area.geoJSON' => 'required_if:tipo,area|array',
            'area.geoJSON.type' => 'required_if:tipo,area|string|in:Feature',
            'area.geoJSON.geometry' => 'required_if:tipo,area|array',
            'area.geoJSON.geometry.type' => 'required_if:tipo,area|string',
            'area.geoJSON.geometry.coordinates' => 'required_if:tipo,area|array',
            
            // Metadatos opcionales de área
            'area.radio' => 'nullable|integer|min:1|max:50000',
            'area.vertices' => 'nullable|integer|min:3|max:1000',
            'area.area' => 'nullable|string|max:100',
            
            // Campos opcionales
            'nombre' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Mensajes de error personalizados en español
     */
    public function messages(): array
    {
        return [
            'tipo.required' => 'El tipo de ubicación es obligatorio',
            'tipo.in' => 'El tipo debe ser "punto" o "area"',
            
            'punto.required_if' => 'Los datos del punto son obligatorios',
            'punto.latitud.required_if' => 'La latitud es obligatoria para puntos',
            'punto.latitud.numeric' => 'La latitud debe ser un número',
            'punto.latitud.between' => 'La latitud debe estar entre -90 y 90 grados',
            'punto.longitud.required_if' => 'La longitud es obligatoria para puntos',
            'punto.longitud.numeric' => 'La longitud debe ser un número',
            'punto.longitud.between' => 'La longitud debe estar entre -180 y 180 grados',
            
            'area.required_if' => 'Los datos del área son obligatorios',
            'area.tipo.required_if' => 'El tipo de área es obligatorio',
            'area.tipo.in' => 'El tipo de área debe ser circulo, poligono o rectangulo',
            'area.geoJSON.required_if' => 'El GeoJSON del área es obligatorio',
            'area.geoJSON.geometry.required_if' => 'La geometría del área es obligatoria',
            
            'area.radio.integer' => 'El radio debe ser un número entero',
            'area.radio.min' => 'El radio mínimo es 1 metro',
            'area.radio.max' => 'El radio máximo es 50,000 metros (50 km)',
            'area.vertices.integer' => 'El número de vértices debe ser un entero',
            'area.vertices.min' => 'Un polígono debe tener al menos 3 vértices',
            'area.vertices.max' => 'Máximo 1000 vértices permitidos',
            
            'nombre.max' => 'El nombre no puede exceder 255 caracteres',
            'descripcion.max' => 'La descripción no puede exceder 1000 caracteres',
        ];
    }

    /**
     * Nombres de atributos para mensajes de error
     */
    public function attributes(): array
    {
        return [
            'tipo' => 'tipo de ubicación',
            'punto.latitud' => 'latitud',
            'punto.longitud' => 'longitud',
            'area.tipo' => 'tipo de área',
            'area.geoJSON' => 'datos geográficos',
            'area.radio' => 'radio',
            'area.vertices' => 'número de vértices',
            'nombre' => 'nombre',
            'descripcion' => 'descripción',
        ];
    }

    /**
     * Validaciones adicionales personalizadas
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Validar que el GeoJSON tenga coordenadas válidas
            if ($this->tipo === 'area' && $this->has('area.geoJSON')) {
                $geoJSON = $this->input('area.geoJSON');
                
                if (isset($geoJSON['geometry']['coordinates'])) {
                    $coordinates = $geoJSON['geometry']['coordinates'];
                    
                    // Validar que no esté vacío
                    if (empty($coordinates)) {
                        $validator->errors()->add(
                            'area.geoJSON',
                            'Las coordenadas del área no pueden estar vacías'
                        );
                    }
                    
                    // Validar rango de coordenadas
                    $this->validateCoordinatesRange($coordinates, $validator);
                }
            }
        });
    }

    /**
     * Validar que las coordenadas estén en rango válido
     */
    private function validateCoordinatesRange($coordinates, $validator)
    {
        // Función recursiva para validar arrays de coordenadas
        foreach ($coordinates as $coord) {
            if (is_array($coord)) {
                if (isset($coord[0]) && isset($coord[1])) {
                    // Es un par de coordenadas [lng, lat]
                    $lng = $coord[0];
                    $lat = $coord[1];
                    
                    if (!is_numeric($lng) || $lng < -180 || $lng > 180) {
                        $validator->errors()->add(
                            'area.geoJSON',
                            "Longitud inválida: {$lng}. Debe estar entre -180 y 180"
                        );
                        break;
                    }
                    
                    if (!is_numeric($lat) || $lat < -90 || $lat > 90) {
                        $validator->errors()->add(
                            'area.geoJSON',
                            "Latitud inválida: {$lat}. Debe estar entre -90 y 90"
                        );
                        break;
                    }
                } else {
                    // Es un array de arrays (ej. polígono con múltiples anillos)
                    $this->validateCoordinatesRange($coord, $validator);
                }
            }
        }
    }
}
