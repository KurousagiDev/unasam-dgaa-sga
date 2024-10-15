<?php

namespace Tramites\Models;

use Illuminate\Database\Eloquent\Model;

class RetiroMateria extends Model
{
    protected $table = 'tramites.retiro_materias';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'rendimiento_id', 'semestre_id', 'ejecutado', 'observacion'
    ];

    protected $casts = [
        'ejecutado' => 'boolean',
        'revisado' => 'boolean'
    ];
}
