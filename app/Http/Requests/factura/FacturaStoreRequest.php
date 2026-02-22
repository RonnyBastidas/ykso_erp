<?php

namespace App\Http\Requests\Factura;

use Illuminate\Foundation\Http\FormRequest;

class FacturaStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'numero_factura'   => ['required', 'string', 'max:100'],
            'fecha_emision'    => ['required', 'date'],
            'nombre_emisor'    => ['required', 'string', 'max:100'],
            'cifnif_emisor'    => ['required', 'string', 'max:100'],
            'domicilio_emisor' => ['required', 'string', 'max:250'],
            'nombre_cliente'   => ['required', 'string', 'max:100'],
            'cifnif_cliente'   => ['required', 'string', 'max:100'],
            'domicilio_cliente' => ['required', 'string', 'max:250'],
            'metodo_pago'      => ['required', 'string', 'max:50'],
            'moneda'           => ['required', 'string', 'size:3'],
            'estado'           => ['nullable', 'string', 'max:50'],
        ];
    }
}
