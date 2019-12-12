<?php

namespace App\Models\Calidad;

use Illuminate\Database\Eloquent\Model;

class Periodo extends Model
{

    protected $connection = 'sqlsrv';
    protected $table = 'calidad.periodos';
}
