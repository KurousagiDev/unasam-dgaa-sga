<?php

namespace App\Models\Audit;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $table = 'audit.horarios';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'usuario_id', 'usuario_type', 'accion', 'fecha', 'escuela_id', 'semestre', 'horario', 'curso',
        'seccion', 'grupo', 'ambiente_id', 'tipo_hora', 'docente_id', 'otros_datos'
    ];
}
