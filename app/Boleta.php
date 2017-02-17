<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Boleta extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'alumno', 'semestre', 'numero', 'monto', 'tipo'
    ];
}
