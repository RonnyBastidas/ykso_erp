<?php

namespace App\Http\Requests\categoria;

use Illuminate\Foundation\Http\FormRequest;

class CategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'    => ['required', 'string', 'max:100'],
            'descripcion'    => ['nullable', 'string', 'max:500'],
        ];
    }
}
