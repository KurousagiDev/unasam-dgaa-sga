<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SituacionEconomica extends Model
{
    protected $table = 'situacion_economica';

    protected $guarded = [
        'id', 'dependencia_economica'
    ];

    protected $casts = [
        'trabajo_estable' => 'boolean',
        'trabajo_eventual' => 'boolean'
    ];
}
