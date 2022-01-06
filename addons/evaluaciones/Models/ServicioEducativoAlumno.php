<?php

namespace Evaluacion\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServicioEducativoAlumno extends Model
{
 //   use SoftDeletes;
    protected $table = 'evaluaciones.apreciacion_servicio_educativo_alumnos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'alumno_id', 'frecuencia_comunicacion_docente', 'materiales_no_presenciales','dificultades','satisfaccion_modalidad_no_presencial',
        'modalidad_clases_preferida','mejor_momento_retomar_clases','principales_preocupaciones','medidas_retorno','nivel_cumplimiento_protocolos'
    ];

    protected $casts = [
    ];
}
