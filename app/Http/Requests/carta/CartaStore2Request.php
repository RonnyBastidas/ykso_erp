<?php

namespace App\Http\Requests\carta;

use Illuminate\Foundation\Http\FormRequest;

class CartaStore2Request extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(3, session('permisos', []));
    }

    public function rules(): array
    {
        return [
            'receta_id' => ['required', 'integer'],
        ];
    }
}
