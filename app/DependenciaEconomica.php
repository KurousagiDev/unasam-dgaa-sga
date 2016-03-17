<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DependenciaEconomica extends Model
{
    protected $table = 'dependecia_economica';

    protected $fillable = [
        'parentesco', 'ocupacion', 'ingreso'
    ];
}
