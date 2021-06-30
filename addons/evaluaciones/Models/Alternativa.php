<?php

namespace Evaluacion\Models;

use Illuminate\Database\Eloquent\Model;

class Alternativa extends Model
{
    protected $table = 'evaluaciones.alternativas';
    protected $connection = 'sqlsrv';

    protected $casts = [
        'valor' => 'int',
        'correcta' => 'boolean'
    ];
}
