<?php

namespace App\Models\Evaluacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActualizacionDatos extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.actualizaciones_datos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'distrito_id', 'cacerio', 'direccion','usuario_id','usuario_type','modificado'
    ];

    protected $casts = [
        'modificado' => 'boolean'
    ];
}
