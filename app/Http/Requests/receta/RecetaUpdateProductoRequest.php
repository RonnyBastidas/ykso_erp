<?php

namespace App\Http\Requests\receta;

use Illuminate\Foundation\Http\FormRequest;

class RecetaUpdateProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(5, session('permisos', []));
    }

    public function rules(): array
    {
        return [
            'cantidad' => ['required', 'numeric'],
        ];
    }
}
