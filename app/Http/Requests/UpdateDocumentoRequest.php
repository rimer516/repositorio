<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDocumentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'min:10', 'max:250'],
            'resumen' => ['required', 'string'],
            'archivo_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'], // Optional on update
            'anio' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'idCarrera' => ['required', 'exists:carreras,idCarrera'],
            'idModalidad' => ['required', 'exists:modalidades,idModalidad'],
            'idArea' => ['required', 'exists:areas,idArea'],
            'idUsuario' => ['sometimes', 'exists:users,idUsuario'],
            'autores' => [
                'required', 
                'array',
                function ($attribute, $value, $fail) {
                    $idModalidad = $this->input('idModalidad');
                    if ($idModalidad) {
                        $modalidad = \App\Models\Modalidad::find($idModalidad);
                        if ($modalidad) {
                            $nombreNorm = strtolower(preg_replace('/\s+/', ' ', trim($modalidad->nombreModalidad)));
                            if (str_contains($nombreNorm, 'proyecto de grado') && count($value) > 1) {
                                $fail('La modalidad "Proyecto de Grado" solo permite un autor.');
                            }
                        }
                    }
                }
            ],
            'autores.*' => ['exists:autores,idAutor'],
            'estado' => ['boolean']
        ];
    }
}
