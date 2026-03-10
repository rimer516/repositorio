<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCarreraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombreCarrera' => ['required', 'string', 'max:255', 'unique:carreras,nombreCarrera'],
            'descripcion' => ['nullable', 'string'],
            'estado' => ['boolean']
        ];
    }
}
