<?php

namespace Evaluacion\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServicioEducativoAlumnoOpcion extends Model
{
    //use SoftDeletes;
    protected $table = 'evaluaciones.apreciacion_servicio_educativo_alumnos_opciones';
    protected $connection = 'sqlsrv';

    protected $fillable = [
       'nombre'
    ];

    protected $casts = [
        'grupo' => 'integer'
    ];
}
