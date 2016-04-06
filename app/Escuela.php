<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Escuela extends Model
{

    protected $casts = [
        'id' => 'string',
        'facultad_id' => 'string'
    ];

    public function facultad()
    {
        return $this->belongsTo(\App\Facultad::class);
    }

    public function getNombreAttribute($value)
    {
        return ucfirst(mb_strtolower($value, 'UTF-8'));
    }
}
