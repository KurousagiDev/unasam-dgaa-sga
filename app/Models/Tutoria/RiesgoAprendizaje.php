<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class RiesgoAprendizaje extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.riesgos_aprendizaje';
}
