<?php

namespace App\Models\Supervision;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $table = 'supervisiones.asistencias';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'supervisor_id', 'validado_por_docente', 'validado_por_alumno', 'alumno_id', 'tema', 'asistentes', 'observaciones', 'carga_lectiva_id'
    ];
}
