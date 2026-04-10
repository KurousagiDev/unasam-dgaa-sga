<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class AlumnoConvalidacion extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'sga.alumno_convalidaciones';

    protected $fillable = [
        'alumno',
        'semestre',
        'tipo_equivalencia',
        'escuela_hasta',
        'curricula_hasta',
        'curso_hasta',
        'escuela_desde_1',
        'curricula_desde_1',
        'curso_desde_1',
        'escuela_desde_2',
        'curricula_desde_2',
        'curso_desde_2',
        'resolucion',
        'tipo_resolucion',
        'promedio',
        'observaciones',
        'usuario_registro',
        'estacion_registro',
        'fecha_registro',
        'rendimiento_id',
    ];

    protected $casts = [
        'promedio' => 'float',
        'rendimiento_id' => 'integer',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
