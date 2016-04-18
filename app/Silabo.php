<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Silabo extends Model
{

    protected $fillable = [
        'semestre', 'curricula', 'curso', 'nombre', 'slug', 'escuela_id', 'seccion'
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

}

