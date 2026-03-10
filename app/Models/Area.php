<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Area extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\HasEstado;

    protected $table = 'areas';
    protected $primaryKey = 'idArea';
    protected $fillable = ['nombreArea', 'descripcion', 'estado'];

    protected $casts = [
        'estado' => 'boolean',
    ];

    public function documentos()
    {
        return $this->hasMany(Documento::class, 'idArea', 'idArea');
    }
}
