<?php

namespace App\Http\Requests\carta;

use Illuminate\Foundation\Http\FormRequest;

class CartaStore3Request extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(3, session('permisos', []));
    }

    public function rules(): array
    {
        return [
            'precio_venta' => ['required', 'numeric', 'min:0', 'max:100'],
            'impuesto' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
