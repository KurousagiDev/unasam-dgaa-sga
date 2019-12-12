<?php

namespace App\Models\EvaluacionCompetencias;

use Illuminate\Database\Eloquent\Model;

class Indicador extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'sga.indicadores_competencias';

    protected $fillable = [
        'nombre'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];
}
