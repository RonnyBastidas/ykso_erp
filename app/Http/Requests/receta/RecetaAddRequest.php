<?php

namespace App\Http\Requests\receta;

use Illuminate\Foundation\Http\FormRequest;

class RecetaAddRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(5, session('permisos', []));
    }

    public function rules(): array
    {
        return [
            'producto_id' => ['required', 'integer'],
            'cantidad' => ['required', 'numeric'],
        ];
    }
}
