<?php

namespace App\Models\Asistencia;

use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    protected $table = 'asistencia.cursos';
    protected $connection = 'sqlsrv';
}
