<?php

namespace App\Http\Requests\Pedido;

use Illuminate\Foundation\Http\FormRequest;

class AddLineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(6, session('permisos', []));
    }

    public function rules(): array
    {
        return [
            'carta_id' => ['required', 'integer'],
        ];
    }
}
