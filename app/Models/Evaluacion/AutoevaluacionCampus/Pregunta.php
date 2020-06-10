<?php

namespace App\Models\Evaluacion\AutoevaluacionCampus;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pregunta extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.autoevaluacion_campus_preguntas';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'numero', 'nombre'
    ];
}
