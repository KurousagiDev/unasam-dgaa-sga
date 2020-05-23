<?php

namespace App\Models\Evaluacion\NecesidadCapacitacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Curso extends Model
{
    use SoftDeletes;
    protected $connection = 'sqlsrv';
    protected $table = 'evaluaciones.necesidades_capacitacion_cursos';

    protected $fillable = ['nombre','prioridad','justificacion'];

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];
}
