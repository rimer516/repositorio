<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombreRol' => ['required', 'string', 'max:255', 'unique:roles,nombreRol'],
            'estado' => ['boolean']
        ];
    }
}
