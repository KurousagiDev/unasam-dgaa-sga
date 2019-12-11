<?php

namespace App\Models\EvaluacionCompetencias;

use Illuminate\Database\Eloquent\Model;

class Nivel extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'sga.niveles_competencias';

    protected $fillable = [
        'nombre', 'peso', 'valor'
    ];
}
