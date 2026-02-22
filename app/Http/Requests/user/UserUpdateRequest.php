<?php

namespace App\Http\Requests\user;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
{

    public function authorize(): bool
    {
        return in_array(1, session('permisos', []));
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:100'],
            'password'    => ['nullable', 'string', 'max:250'],
            'permisos'   => ['required', 'array'],
            'permisos.*' => ['integer'],
        ];
    }
}
