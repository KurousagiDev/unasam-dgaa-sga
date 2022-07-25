<?php

namespace Evaluacion\Models\SeguimientoIngresante;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pregunta extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.seguimiento_ingresantes_preguntas';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'numero', 'nombre'
    ];
    
    protected $casts = [
        'grupo' => 'integer'
    ];
}
