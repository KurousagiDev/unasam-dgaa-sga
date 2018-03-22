<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MinimoCicloAlumno extends Model
{
    use SoftDeletes;

    protected $table = 'sga.minimo_ciclo_alumnos';
    protected $connection = 'sqlsrv';

    //protected $dateFormat = 'Y-d-m H:i:s';

    protected $casts = [
        'ciclo_minimo' => 'integer',
        'ciclo_maximo' => 'integer'
    ];

}
