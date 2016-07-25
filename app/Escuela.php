<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Escuela extends Model
{

    protected $casts = [
        'id' => 'string',
        'facultad_id' => 'string'
    ];

    protected $visible = [
        'id', 'nombre', 'facultad'
    ];

    public function facultad()
    {
        return $this->belongsTo(Facultad::class);
    }

    public function getNombreAttribute($value)
    {
        return ucfirst(mb_strtolower($value, 'UTF-8'));
    }

    public function users()
    {
        return $this->belongsToMany(\App\User::class);
    }
}
