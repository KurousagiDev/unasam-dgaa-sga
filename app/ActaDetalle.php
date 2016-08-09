<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActaDetalle extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'promedio_final',
        'promedio_sustituido',
        'aplazado',
        'promedio_calculado_final',
        'promedio_original_final',
        'alumno'
    ];
}
