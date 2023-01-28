<?php

namespace App\Models\Audit;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ErrorMatricula extends Model
{
    use SoftDeletes;
    protected $table = 'audit.errores_matricula';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'alumno_id', 'tipo', 'detalle', 'semestre'
    ];
}
