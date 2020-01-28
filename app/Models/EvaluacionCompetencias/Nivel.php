<?php

namespace App\Models\EvaluacionCompetencias;

use Illuminate\Database\Eloquent\Model;

class Nivel extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'sga.niveles_competencias';

    protected $fillable = [
        'nombre', 'desde', 'hasta', 'color', 'curso_programado_id'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];
}
