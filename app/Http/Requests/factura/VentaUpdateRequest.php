<?php

namespace App\Http\Requests\Factura;

use Illuminate\Foundation\Http\FormRequest;

class VentaUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'nombre_cliente'   => ['required', 'string', 'max:100'],
            'cifnif_cliente'   => ['required', 'string', 'max:100'],
            'domicilio_cliente' => ['required', 'string', 'max:250'],
        ];
    }
}
