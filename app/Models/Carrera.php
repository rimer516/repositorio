<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Carrera extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\HasEstado;

    protected $table = 'carreras';
    protected $primaryKey = 'idCarrera';
    protected $fillable = ['nombreCarrera', 'descripcion', 'estado'];

    protected $casts = [
        'estado' => 'boolean',
    ];

    public function documentos()
    {
        return $this->hasMany(Documento::class, 'idCarrera', 'idCarrera');
    }
}
