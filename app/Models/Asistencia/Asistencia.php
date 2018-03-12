<?php

namespace App\Models\Asistencia;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $table = 'asistencia.asistencias';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'estado', 'clase_id', 'alumno'
    ];
}
