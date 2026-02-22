<?php

namespace App\Http\Requests\receta;

use Illuminate\Foundation\Http\FormRequest;

class RecetaStore1Request extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(5, session('permisos', []));
    }

    public function rules(): array
    {
        return [
            'nombre'    => ['required', 'string', 'max:100'],
        ];
    }
}
