<?php

namespace App\Models\Sga;

use App\Curso;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ValidacionCursoSemestre extends Model
{
    use SoftDeletes;

    protected $table = 'sga.validaciones_curso_semestre';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'escuela_id', 'semestre_id', 'usuario_type', 'usuario_id'
    ];

    protected $casts = [
    ];

}
