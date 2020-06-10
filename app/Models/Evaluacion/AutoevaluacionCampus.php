<?php

namespace App\Models\Evaluacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AutoevaluacionCampus extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.autoevaluaciones_campus';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'pregunta_id', 'valoracion','usuario_id','usuario_type'
    ];
}
