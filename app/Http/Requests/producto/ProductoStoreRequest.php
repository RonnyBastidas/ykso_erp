<?php

namespace App\Http\Requests\producto;

use Illuminate\Foundation\Http\FormRequest;

class ProductoStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'categoria_id' => ['required', 'integer'],
            'cantidad_min' => ['required', 'numeric'],
            'unidad_medida_id' => ['required', 'integer'],
        ];
    }
}
