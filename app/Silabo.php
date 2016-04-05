<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Silabo extends Model
{

    protected $fillable = [
        'semestre', 'curricula', 'curso', 'nombre', 'slug'
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

}

