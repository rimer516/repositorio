<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAreaRequest extends FormRequest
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
            'nombreArea' => ['required', 'string', 'max:255', Rule::unique('areas', 'nombreArea')->ignore($this->route('area'), 'idArea')],
            'descripcion' => ['nullable', 'string'],
            'estado' => ['boolean']
        ];
    }
}
