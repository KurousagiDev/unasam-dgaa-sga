<?php

namespace App\Models\Evaluacion;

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
