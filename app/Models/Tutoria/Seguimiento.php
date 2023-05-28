<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Seguimiento extends Model
{
    protected $table = 'tutoria.seguimientos';
    protected $connection = 'sqlsrv';

    protected $casts = [
        'derivado_bienestar' => 'boolean',
        'derivado_director_escuela' => 'boolean'
    ];

    protected $fillable = [
        'numero_sesion', 'problemas_academicos', 'problemas_personales', 'soluciones_academicos', 'soluciones_personales', 'observaciones_academicos', 'observaciones_personales', 'derivado_bienestar', 'derivado_director_escuela', 'atendido'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];
}
