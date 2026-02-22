<?php

namespace App\Http\Requests\carta;

use Illuminate\Foundation\Http\FormRequest;

class CartaStore1Request extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(3, session('permisos', []));
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'nombre_comercial' => ['required', 'string', 'max:100'],
            'tipo_id' => ['required', 'integer'],
        ];
    }
}
