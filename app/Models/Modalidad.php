<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Modalidad extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\HasEstado;

    protected $table = 'modalidades';
    protected $primaryKey = 'idModalidad';
    protected $fillable = ['nombreModalidad', 'descripcion', 'estado'];

    protected $casts = [
        'estado' => 'boolean',
    ];

    public function documentos()
    {
        return $this->hasMany(Documento::class, 'idModalidad', 'idModalidad');
    }
}
