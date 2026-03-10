<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateModalidadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombreModalidad' => ['required', 'string', 'max:255', Rule::unique('modalidades', 'nombreModalidad')->ignore($this->route('modalidad'), 'idModalidad')],
            'descripcion' => ['nullable', 'string'],
            'estado' => ['boolean']
        ];
    }
}
