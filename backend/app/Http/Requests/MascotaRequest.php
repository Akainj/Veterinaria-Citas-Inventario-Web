<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MascotaRequest extends FormRequest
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
            'nombre' => 'required|string|max:255',
            'sexo' => 'required|in:macho,hembra',
            'peso' => 'nullable|numeric',
            'descripcion' => 'required|string',
            'fecha_nacimiento' => 'required|date',
            'raza_id' => 'required|exists:razas,id',
            'cliente_id' => 'required|exists:clientes,id',
        ];
    }
}
