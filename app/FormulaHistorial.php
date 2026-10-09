<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FormulaHistorial extends Model
{
    protected $table = 'formulas_historial';

    public $timestamps = false;

    protected $fillable = [
        'formula_id',
        'accion',
        'curso_programado_id',
        'variable',
        'peso',
        'descripcion',
        'tipo',
        'variable_id',
        'fecha_programada',
        'modificable_hasta',
        'modificado',
        'sustituible',
        'usuario',
        'fecha_cambio',
    ];
}
