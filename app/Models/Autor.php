<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Autor extends Model
{
    use HasFactory, \App\Traits\HasEstado;

    protected $table = 'autores';
    protected $primaryKey = 'idAutor';

    protected $fillable = [
        'nombres',
        'apellidos',
        'ci',
        'telefono',
        'fecha_nacimiento',
        'Genero',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
        'fecha_nacimiento' => 'date',
    ];

    protected $appends = ['full_name'];

    public function getFullNameAttribute()
    {
        return "{$this->nombres} {$this->apellidos}";
    }

    public function documentos()
    {
        return $this->belongsToMany(\App\Models\Documento::class, 'documento_autores', 'idAutor', 'idDocumento');
    }
}
