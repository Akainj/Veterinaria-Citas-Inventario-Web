<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class ConsultaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pre_diagnostico' => 'nullable|string|max:255',
            'descripcion_consulta' => 'required|string',
            'indicaciones' => 'nullable|string',
            'cita_id' => 'required|exists:citas,id',
            'total_servicios' => 'nullable|numeric|min:0',
            'total_producto' => 'nullable|numeric|min:0',
            'total' => 'nullable|numeric|min:0',

            // campos de los servicios
            'servicios' => 'required|array',
            'servicios.*.servicio_id' => 'required|exists:servicios,id',
            'servicios.*.total' => 'nullable|numeric|min:0',

            // campos de los productos en los servicios
            'servicios.*.productos' => 'nullable|array',
            'servicios.*.productos.*.producto_id' => 'required|exists:productos,id',
            'servicios.*.productos.*.cantidad' => 'required|integer|min:1'
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser una cadena de texto.',
            'max' => 'El campo :attribute no puede tener más de :max caracteres.',
            'numeric' => 'El campo :attribute debe ser un número.',
            'min' => 'El campo :attribute debe ser mayor o igual a :min.',
            'exists' => 'El campo :attribute seleccionado no existe.',
        ];
    }

    public function attributes(): array
    {
        return [
            'descripcion_consulta' => 'descripcion de la consulta',
            'cita_id' => 'cita',
            'servicios.*.servicio_id' => 'servicio',
            'servicios.*.productos.*.producto_id' => 'producto',
        ];
    }
}

