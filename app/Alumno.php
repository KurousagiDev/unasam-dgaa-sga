<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Alumno extends Authenticatable
{
    public $incrementing = false;

    protected $casts = [
        'id' => 'string'
    ];
}
