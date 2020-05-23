<?php

namespace App\Models\Evaluacion\NecesidadCapacitacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Funcion extends Model
{
    use SoftDeletes;
    protected $connection = 'sqlsrv';
    protected $table = 'evaluaciones.necesidades_capacitacion_funciones';

    protected $fillable = ['nombre'];

}
