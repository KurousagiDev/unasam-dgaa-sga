<?php

namespace App\Models\Alumno;

use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    protected $table = 'sga.estado_alumnos';
    protected $connection = 'sqlsrv';
    protected $casts = [
        'puede_matricularse' => 'boolean',
        'empadronado' => 'boolean',
        'esta_matriculado' => 'boolean'
    ];

    protected $fillable = [
        'puede_matricularse', 'tipo_matricula', 'estado_id', 'alumno_id'
    ];

    protected $hidden = ['created_at', 'updated_at'];

}
