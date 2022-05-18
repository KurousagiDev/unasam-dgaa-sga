<?php

namespace Evaluacion\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeRetornoClases extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.fe_retorno_clases';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'encuestado_id', 'encuestado_type', 'tipo_clases','gimnasio','biblioteca_facultades',
        'biblioteca_central','comedor_universitario','sugerencia'
    ];

    protected $casts = [
    ];
}
