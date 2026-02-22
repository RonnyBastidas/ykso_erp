<?php

namespace App\Http\Requests\CartaTipo;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(3, session('permisos', []));
    }

    public function rules(): array
    {
        return [
            'nombre'    => ['required', 'string', 'max:100'],
        ];
    }
}
