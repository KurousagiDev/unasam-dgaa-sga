<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Alumno extends Authenticatable
{
    public $incrementing = false;

    protected $casts = [
        'id' => 'string',
        'escuela_id' => 'string'
    ];


    protected $dates = [
        'fecha_nacimiento'
    ];

    public function escuela()
    {
        return $this->belongsTo(\App\Escuela::class);
    }

    public function fichas()
    {
        return $this->belongsTo(\App\Ficha::class);
    }

    public function getApellidoPaternoAttribute($value)
    {
        return ucfirst(strtolower($value));
    }

    public function getApellidoMaternoAttribute($value)
    {
        return ucfirst(strtolower($value));
    }

    public function getNombreAttribute($value)
    {
        return ucwords(strtolower($value));
    }
}
