<?php

namespace App\Models\Evaluacion;

use Illuminate\Database\Eloquent\Model;

class Emprendedor extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'evaluaciones.emprendedores';

    protected $fillable = [
        'emprendedor', 'promovido_universidad', 'anio_proyecto', 'proyecto_continua', 'usuario_id', 'usuario_type'
    ];

}
