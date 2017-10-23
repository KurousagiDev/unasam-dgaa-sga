<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Fundado extends Model
{
    protected $fillable = [
        'alumno_id', 'tiene_carta_compromiso', 'fecha_compromiso', 'validado'
    ];

    protected $dates = [
        'fecha_compromiso'
    ];
}
