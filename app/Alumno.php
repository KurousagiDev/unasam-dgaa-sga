<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Alumno extends Authenticatable
{
    public $incrementing = false;

    protected $casts = [
        'id' => 'string'
    ];

    public function getApellidoPaternoAttribute($value)
    {
        return strtolower($value);
    }

    public function getApellidoMaternoAttribute($value)
    {
        return strtolower($value);
    }

    public function getNombreAttribute($value)
    {
        return strtolower($value);
    }
}
