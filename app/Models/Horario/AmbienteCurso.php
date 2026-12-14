<?php

namespace App\Models\Horario;

use App\Models\Maestros\Ambiente;
use Illuminate\Database\Eloquent\Model;

class AmbienteCurso extends Model
{
    protected $table = 'horarios.ambiente_curso';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'curso_id',
        'ambiente_id',
    ];
}
