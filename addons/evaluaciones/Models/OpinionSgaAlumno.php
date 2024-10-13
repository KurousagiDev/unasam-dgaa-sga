<?php

namespace Evaluacion\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OpinionSgaAlumno extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.encuesta_ogtise_opinion_sga_alumnos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        '6_frecuencia', '6_2_a', '6_2_b', '6_2_c', '6_2_d', '6_2_e', '7_a', '7_b', '7_c', '7_d', '7_e', '7_f', '7_g', 'alumno_id', 'semestre'
    ];

}
