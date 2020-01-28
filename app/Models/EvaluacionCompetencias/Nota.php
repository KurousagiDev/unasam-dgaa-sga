<?php

namespace App\Models\EvaluacionCompetencias;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Nota extends Model
{
    use SoftDeletes;
    protected $connection = 'sqlsrv';
    protected $table = 'sga.notas_competencias';

    protected $fillable = [
        'indicador_id', 'alumno_id', 'valor'
    ];

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];
}
