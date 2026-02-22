<?php

namespace App\Http\Requests\mesa;

use Illuminate\Foundation\Http\FormRequest;

class MesaRequest extends FormRequest
{

    public function authorize(): bool
    {
        return in_array(6, session('permisos', []));
    }

    public function rules(): array
    {
        return [
            'nombre'    => ['required', 'string', 'max:100'],
        ];
    }
}

