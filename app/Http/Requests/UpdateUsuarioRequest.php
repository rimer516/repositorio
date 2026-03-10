<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->route('usuario'), 'idUsuario')],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'Ci' => ['required', 'string', 'max:8', Rule::unique('users', 'Ci')->ignore($this->route('usuario'), 'idUsuario')],
            'fechaNacimiento' => ['required', 'date'],
            'idRol' => ['required', 'exists:roles,idRol'],
            'estado' => ['boolean']
        ];
    }
}
