<?php

namespace App\Http\Requests\receta;

use Illuminate\Foundation\Http\FormRequest;

class RecetaPreparacionUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(5, session('permisos', []));
    }

    public function rules(): array
    {
        return [
            'orden'    => ['required', 'numeric', 'min:1'],
            'nombre'    => ['required', 'string', 'max:100'],
            'preparacion'    => ['required', 'string', 'max:2000'],
        ];
    }
}
