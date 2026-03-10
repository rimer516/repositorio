<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCarreraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombreCarrera' => ['required', 'string', 'max:255', Rule::unique('carreras', 'nombreCarrera')->ignore($this->route('carrera'), 'idCarrera')],
            'descripcion' => ['nullable', 'string'],
            'estado' => ['boolean']
        ];
    }
}
