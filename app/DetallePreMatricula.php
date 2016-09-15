<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetallePreMatricula extends Model
{
    use SoftDeletes;

    protected  $table = 'detalle_prematriculas';
    protected $fillable = [
        'Alumno', 'Semestre', 'Curso', 'Curricula', 'Escuela', 'Nombre', 'NumeroCreditos',
        'TipoCurso', 'veces', 'seleccionado', 'bloqueado', 'Ciclo', 'valor', 'tipo'
    ];

    protected $casts = [
        'seleccionado' => 'boolean',
        'bloqueado' => 'boolean',
        'valor' => 'integer',
        'veces' => 'integer',
        'NumeroCreditos' => 'integer'
    ];
}
