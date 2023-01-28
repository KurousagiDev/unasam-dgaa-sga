<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JustificacionEspecial extends Model
{
    use SoftDeletes;
    protected $connection = 'sqlsrv';
    protected $table = 'sga.justificaciones_matricula_especial';

    protected $fillable = [
        'alumno_id', 'justificacion', 'semestre'
    ];
}
