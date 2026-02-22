<?php

namespace App\Http\Requests\empresa;

use Illuminate\Foundation\Http\FormRequest;

class EmpresaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'   => ['required', 'string', 'max:100'],
            'cifnif'   => ['required', 'string', 'max:100'],
            'domicilio'   => ['required', 'string', 'max:250'],
            'moneda'           => ['required', 'string', 'size:3'],
        ];
    }
}
