<?php

namespace App\Models\Indicadores;

use Illuminate\Database\Eloquent\Model;

class ResumenActa extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'indicadores.resumenes_actas';

    protected $fillable = [
        'semestre', 'avance', 'cursos_programados', 'silabos', 'formulas', 'validados', 'total', 'fecha', 'usuario_type', 'usuario_id'
    ];

    protected $casts = [
        'avance' => 'float'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];
}
