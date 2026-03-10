<?php

namespace App\Traits;

trait HasEstado
{
    public function scopeActivo($query)
    {
        return $query->where('estado', true);
    }
    
    public function scopeInactivo($query)
    {
        return $query->where('estado', false);
    }
}
