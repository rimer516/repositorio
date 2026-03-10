<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'Ci' => ['required', 'string', 'max:8', 'unique:users,Ci'],
            'fechaNacimiento' => ['required', 'date'],
            'idRol' => ['required', 'exists:roles,idRol'],
            'estado' => ['boolean']
        ];
    }
}
