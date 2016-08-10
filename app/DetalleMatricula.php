<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetalleMatricula extends Model
{
    use SoftDeletes;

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
