<?php

namespace App\Http\Requests\factura;

use Illuminate\Foundation\Http\FormRequest;

class LineaStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'producto_id' => ['required', 'integer'],
            'cantidad'        => ['required', 'integer', 'min:1'],
            'precio_unitario' => ['required', 'numeric', 'min:0.01'],
            'descuento'       => ['nullable', 'numeric', 'min:0', 'max:100'],
            'impuesto'        => ['nullable', 'numeric', 'min:0', 'max:100']
        ];
    }
}
