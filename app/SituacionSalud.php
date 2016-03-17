<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SituacionSalud extends Model
{
    protected $table = 'situacion_salud';

    protected $fillable = [
        'enfermedades', 'accidentes', 'observaciones'
    ];
}
