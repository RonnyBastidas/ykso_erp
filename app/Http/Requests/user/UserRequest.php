<?php

namespace App\Http\Requests\user;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(1, session('permisos', []));
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:100'],
            'password'    => ['required', 'string', 'max:250'],
            'permisos'   => ['required', 'array'],
            'permisos.*' => ['integer'],
        ];
    }
}
