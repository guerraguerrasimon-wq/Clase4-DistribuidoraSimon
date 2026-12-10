<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChocolateRequest extends FormRequest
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
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'tipo' => ['required', 'string', Rule::in(['negro', 'blanco', 'con_leche'])],
            'precio' => ['required', 'numeric', 'gt:0'],
            'porcentaje_cacao' => ['nullable', 'integer', 'min:0', 'max:100'],
            'cantidad_disponible' => ['required', 'integer', 'min:0'],
            'imagen' => ['nullable', 'string', 'max:255'],
            'disponible' => ['required', 'boolean'],
        ];
    }
}
