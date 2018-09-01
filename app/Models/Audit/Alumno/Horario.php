<?php

namespace App\Models\Audit\Alumno;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $table = 'audit.alumno_horarios';
    protected $connection = 'sqlsrv';

    protected $fillable = ['alumno_id', 'ingresante_id', 'ingresante_type'];


}
