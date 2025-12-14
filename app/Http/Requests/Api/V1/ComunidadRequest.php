<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class ComunidadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $comunidadId = $this->route('comunidad');

        $rules = [
            'name' => ['required', 'string', 'max:100', 'unique:gup_c_comunidades,name,' . $comunidadId],
            'nit_identificacion' => ['nullable', 'string', 'max:30', 'unique:gup_c_comunidades,nit_identificacion,' . $comunidadId],
            'fecha_fundacion' => ['nullable', 'date', 'before_or_equal:today'],
            'tiene_personeria_juridica' => ['nullable', 'boolean'],
            'lengua_materna' => ['nullable', 'string', 'max:100'],
            'tradiciones_culturales' => ['nullable', 'string'],
            'sitios_interes_cultural' => ['nullable', 'string'],
            'direccion_sede' => ['required', 'string'],
            'correo_contacto' => ['required', 'email', 'max:50'],
            'representante' => ['required', 'string', 'max:191'],
            'id_tipo_comunidad' => ['required', 'integer', 'exists:gup_c_tipos_comunidades,id'],
            'latitud' => ['required', 'string', 'max:50'],
            'longitud' => ['required', 'string', 'max:50'],
        ];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre de la comunidad es obligatorio',
            'name.unique' => 'Ya existe una comunidad con este nombre',
            'nit_identificacion.unique' => 'Este NIT/Identificación ya está registrado',
            'fecha_fundacion.before_or_equal' => 'La fecha de fundación no puede ser futura',
            'direccion_sede.required' => 'La dirección de la sede es obligatoria',
            'correo_contacto.required' => 'El correo de contacto es obligatorio',
            'correo_contacto.email' => 'El correo debe ser una dirección válida',
            'representante.required' => 'El nombre del representante es obligatorio',
            'id_tipo_comunidad.required' => 'Debe seleccionar un tipo de comunidad',
            'id_tipo_comunidad.exists' => 'El tipo de comunidad seleccionado no existe',
            'latitud.required' => 'La latitud es obligatoria (marque la ubicación en el mapa)',
            'longitud.required' => 'La longitud es obligatoria (marque la ubicación en el mapa)',
        ];
    }
}
