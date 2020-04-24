<?php

namespace App\Models\Evaluacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TecnologiaDigital extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.tecnologias_digitales';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'pc', 'laptop', 'smartphone', 'internet', 'nivel', 'usuario_id', 'usuario_type','clasificacion_socioeconomica','sis',
        'departamento','provincia','distrito','caserio','ocupacion_padres','familiares','promedio_ingresos_familiares','actualizado'
    ];

    protected $casts = [
        'pc' => 'boolean',
        'laptop' => 'boolean',
        'smartphone' => 'boolean',
        'internet' => 'boolean',
        'nivel' => 'integer'
    ];
}
