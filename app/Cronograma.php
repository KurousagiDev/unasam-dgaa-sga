<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cronograma extends Model
{
    protected $fillable = [
        'semestre', 'fecha_inicio', 'fecha_fin', 'semana_inicio', 'semana_fin'
    ];

    protected $dates = [
        'fecha_inicio', 'fecha_fin'
    ];
}
