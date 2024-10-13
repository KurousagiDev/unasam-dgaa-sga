<?php

namespace Evaluacion\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OpinionSgaDocente extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.encuesta_ogtise_opinion_sga_docentes';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        '6_anios',
        '7_frecuencia',
        '7_a',
        '7_b',
        '7_c',
        '7_d',
        '7_e',
        '7_f',
        '7_g',
        '7_h',
        '7_i',
        '7_j',
        '7_k',
        '7_l',
        '8_a',
        '8_b',
        '8_c',
        '8_d',
        '8_e',
        '8_f',
        '8_g',
        '8_h',
        'adicionales',
        'trabajador_id',
        'semestre'
    ];

}
