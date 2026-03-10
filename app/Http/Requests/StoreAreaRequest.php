<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAreaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombreArea' => ['required', 'string', 'max:255', 'unique:areas,nombreArea'],
            'descripcion' => ['nullable', 'string'],
            'estado' => ['boolean']
        ];
    }
}
