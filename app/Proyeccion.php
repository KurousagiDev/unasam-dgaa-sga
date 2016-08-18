<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Proyeccion extends Model
{
    protected $fillable = [
        'curso', 'curricula', 'escuela_id', 'semestre', 'alumnos'
    ];
}
