<?php

namespace App\Models\Evaluacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RenovacionDatosMoviles extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.renovacion_datos_moviles';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'departamento_id', 'provincia_id', 'distrito_id', 'localidad', 'direccion', 'centro_poblado', 'cacerio', 'aahh', 'claro', 'movistar', 'bitel', 'entel', 'cobertura', 'nivel_satisfacion', 'usuario_id', 'usuario_type'
    ];
}
