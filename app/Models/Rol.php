<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rol extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\HasEstado;

    protected $table = 'roles';
    protected $primaryKey = 'idRol';
    protected $fillable = ['nombreRol', 'estado'];

    protected $casts = [
        'estado' => 'boolean',
    ];

    public function usuarios()
    {
        return $this->hasMany(User::class, 'idRol', 'idRol');
    }
}
