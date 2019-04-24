<?php

namespace App\Models\Asistencia;

use App\CursoProgramadoGrupo;
use App\Horario;
use Illuminate\Database\Eloquent\Model;

class ValidacionAsistencias extends Model
{
    protected $table = 'audit.validacion_asistencias';
    protected $connection = 'sqlsrv';
    public $timestamps = false;

    protected $fillable = [
        'clase_id','Alumno','password_ingresado','password_actual','fecha_registro','usuario'
    ];

}
