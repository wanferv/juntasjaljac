<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CiudadanoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Ajustar según la lógica de autorización
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'tipo_identificacion_id' => 'nullable|integer|exists:gen_tipos_identificacion,id',
            'identificacion' => 'required|string|max:20',
            'nombre1' => 'required|string|max:50',
            'nombre2' => 'nullable|string|max:50',
            'apellido1' => 'required|string|max:50',
            'apellido2' => 'nullable|string|max:50',
            'fecha_nacimiento' => 'required|date|before:today',
            'genero_id' => 'nullable|integer|exists:gen_generos,id',
            'pais_id' => 'nullable|integer|exists:gen_paises,id',
            'departamento_id' => 'nullable|integer|exists:gen_departamentos,id',
            'ciudad_id' => 'nullable|integer|exists:gen_ciudades,id_ciudad',
            'barrio_id' => 'nullable|integer|exists:gen_barrios,id',
            'id_zona' => 'nullable|integer|exists:gen_zonas,id',
            'id_comuna' => 'nullable|integer|exists:gen_comunas,id',
            'id_corregimiento' => 'nullable|integer|exists:gen_corregimientos,id',
            'id_veredad' => 'nullable|integer|exists:gen_veredas,id',
            'direccion' => 'nullable|string',
            // Requerido porque numero_contacto en BD es NOT NULL
            'telefono' => 'required|string|max:15|regex:/^[0-9+\-\s()]+$/',
            'email' => 'nullable|email|max:100',
            'id_estado_civil' => 'nullable|integer|exists:gen_estados_civiles,id',
            'id_grupo_etnico' => 'nullable|integer|exists:gen_etnias,id',
            'discapacidad_id' => 'nullable|integer|exists:gen_discapacidades,id',
            'id_nivel_educativo' => 'nullable|integer|exists:gen_niveles_educativos,id',
            // Ocupación es opcional
            'ocupacion_id' => 'nullable|integer|exists:gen_ocupaciones,id',
            'id_regimen_salud' => 'nullable|integer|exists:gen_regimen_salud,id',
            'id_nivel_ingresos' => 'nullable|integer|exists:gen_nivel_ingresos,id',
            'id_situacion_laboral' => 'nullable|integer|exists:gen_situacion_laboral,id',
            'id_comunidades_asociacion' => 'nullable|integer|exists:gup_c_tipos_comunidades,id',
            'id_pension' => 'nullable|integer|exists:gen_pension,id',
            'id_estado_ciudadano' => 'nullable|integer|exists:gen_estados_ciudadanos,id',
            'estrato' => 'nullable|integer|min:1|max:6',
            'latitud' => 'nullable|numeric|between:-90,90',
            'longitud' => 'nullable|numeric|between:-180,180',
            'observacion' => 'nullable|string',
            'estado' => 'sometimes|boolean'
        ];

        // Si es actualización, la identificación debe ser única excepto para el registro actual
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $id = $this->route('ciudadano');
            $rules['identificacion'] .= '|unique:gup_ciudadanos,numero_identificacion,' . $id;
        } else {
            $rules['identificacion'] .= '|unique:gup_ciudadanos,numero_identificacion';
        }

        // Si se proporciona email, debe ser único
        if ($this->has('email') && !empty($this->get('email'))) {
            if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
                $id = $this->route('ciudadano');
                $rules['email'] .= '|unique:gup_ciudadanos,email,' . $id;
            } else {
                $rules['email'] .= '|unique:gup_ciudadanos,email';
            }
        }

        return $rules;
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'tipo_identificacion_id' => 'tipo de identificación',
            'identificacion' => 'número de identificación',
            'nombre1' => 'primer nombre',
            'nombre2' => 'segundo nombre',
            'apellido1' => 'primer apellido',
            'apellido2' => 'segundo apellido',
            'fecha_nacimiento' => 'fecha de nacimiento',
            'genero_id' => 'género',
            'pais_id' => 'país',
            'departamento_id' => 'departamento',
            'ciudad_id' => 'ciudad',
            'barrio_id' => 'barrio',
            'direccion' => 'dirección',
            'telefono' => 'teléfono',
            'email' => 'correo electrónico',
            'id_estado_civil' => 'estado civil',
            'id_grupo_etnico' => 'grupo étnico',
            'discapacidad_id' => 'tipo de discapacidad',
            'id_nivel_educativo' => 'nivel educativo',
            'ocupacion_id' => 'ocupación',
            'id_zona' => 'zona',
            'id_comuna' => 'comuna',
            'id_corregimiento' => 'corregimiento',
            'id_veredad' => 'vereda',
            'id_regimen_salud' => 'régimen de salud',
            'id_nivel_ingresos' => 'nivel de ingresos',
            'id_situacion_laboral' => 'situación laboral',
            'id_comunidades_asociacion' => 'tipo de comunidad',
            'id_pension' => 'pensión',
            'id_estado_ciudadano' => 'estado del ciudadano',
            'estrato' => 'estrato socioeconómico',
            'latitud' => 'latitud',
            'longitud' => 'longitud',
            'observacion' => 'observación',
            'estado' => 'estado'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // Reglas genéricas
            'required' => 'El campo :attribute es obligatorio.',
            'identificacion.required' => 'El número de identificación es obligatorio.',
            'identificacion.unique' => 'Ya existe un ciudadano con este número de identificación.',
            'nombre1.required' => 'El primer nombre es obligatorio.',
            'apellido1.required' => 'El primer apellido es obligatorio.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.regex' => 'El formato del teléfono no es válido.',
            'email.email' => 'El formato del correo electrónico no es válido.',
            'email.unique' => 'Ya existe un ciudadano con este correo electrónico.',
            'estrato.between' => 'El estrato debe estar entre 1 y 6.',
            'latitud.between' => 'La latitud debe estar entre -90 y 90 grados.',
            'longitud.between' => 'La longitud debe estar entre -180 y 180 grados.'
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param Validator $validator
     * @return void
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422)
        );
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        // Limpiar y formatear datos antes de la validación
        if ($this->has('identificacion')) {
            $this->merge([
                'identificacion' => preg_replace('/[^0-9]/', '', $this->identificacion)
            ]);
        }

        if ($this->has('telefono')) {
            $this->merge([
                'telefono' => preg_replace('/[^0-9+\-\s()]/', '', $this->telefono)
            ]);
        }

        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim($this->email))
            ]);
        }

        // Convertir strings vacíos a null para campos opcionales
        $nullableFields = [
            'nombre2', 'apellido2', 'direccion', 'telefono', 'email', 
            'observacion', 'tipo_identificacion_id', 'genero_id', 
            'pais_id', 'departamento_id', 'ciudad_id', 'barrio_id',
            'estado_civil_id', 'grupo_etnico_id', 'discapacidad_id',
            'nivel_educativo_id', 'ocupacion_id', 'estrato',
            'latitud', 'longitud', 'id_zona', 'id_comuna', 'id_corregimiento', 'id_veredad',
            'id_regimen_salud', 'id_nivel_ingresos', 'id_situacion_laboral', 'id_comunidades_asociacion', 'id_pension', 'id_estado_ciudadano'
        ];

        // Fallback: si llega el campo antiguo 'observaciones', trasladarlo a 'observacion' si este no viene
        if ($this->has('observaciones') && !$this->has('observacion')) {
            $this->merge(['observacion' => $this->get('observaciones')]);
        }

        $data = [];
        foreach ($nullableFields as $field) {
            if ($this->has($field) && $this->get($field) === '') {
                $data[$field] = null;
            }
        }

        if (!empty($data)) {
            $this->merge($data);
        }
    }
}