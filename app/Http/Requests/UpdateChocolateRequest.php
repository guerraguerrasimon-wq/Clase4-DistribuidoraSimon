<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateChocolateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'descripcion' => ['sometimes', 'nullable', 'string'],
            'tipo' => ['sometimes', 'required', 'string', Rule::in(['negro', 'blanco', 'con_leche'])],
            'precio' => ['sometimes', 'required', 'numeric', 'gt:0'],
            'porcentaje_cacao' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:100'],
            'cantidad_disponible' => ['sometimes', 'required', 'integer', 'min:0'],
            'imagen' => ['sometimes', 'nullable', 'string', 'max:255'],
            'disponible' => ['sometimes', 'required', 'boolean'],
        ];
    }
}
