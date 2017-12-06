<?php

namespace App\Models\Alumno;

use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    protected $table = 'sga.matriculas';
    protected $connection = 'sqlsrv';

    protected $casts = [
        'validado' => 'boolean',
        'verificado' => 'boolean'
    ];
}
