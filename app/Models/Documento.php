<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Documento extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\HasEstado;

    protected $table = 'documentos';
    protected $primaryKey = 'idDocumento';
    protected $fillable = [
        'titulo', 
        'resumen', 
        'archivo_pdf', 
        'anio', 
        'fecha_subida', 
        'estado', 
        'idCarrera', 
        'idModalidad', 
        'idArea',
        'idUsuario'
    ];

    protected $casts = [
        'estado' => 'boolean',
        'fecha_subida' => 'datetime',
    ];

    public function carrera()
    {
        return $this->belongsTo(Carrera::class, 'idCarrera', 'idCarrera');
    }

    public function modalidad()
    {
        return $this->belongsTo(Modalidad::class, 'idModalidad', 'idModalidad');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'idArea', 'idArea');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'idUsuario', 'idUsuario');
    }
    
    public function autores()
    {
        return $this->belongsToMany(Autor::class, 'documento_autores', 'idDocumento', 'idAutor')
                    ->withTimestamps();
    }
}
