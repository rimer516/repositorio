<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombreRol' => ['required', 'string', 'max:255', Rule::unique('roles', 'nombreRol')->ignore($this->route('rol'), 'idRol')],
            'estado' => ['boolean']
        ];
    }
}
