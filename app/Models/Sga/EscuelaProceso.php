<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class EscuelaProceso extends Model
{
    protected $table = 'sga.escuela_proceso';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'semestre_id', 'escuela_id', 'proceso_id', 'permitido'
    ];

    protected $casts = [
        'permitido' => 'boolean'
    ];
}
