<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreModalidadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombreModalidad' => ['required', 'string', 'max:255', 'unique:modalidades,nombreModalidad'],
            'descripcion' => ['nullable', 'string'],
            'estado' => ['boolean']
        ];
    }
}
