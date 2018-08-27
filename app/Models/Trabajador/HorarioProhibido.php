<?php

namespace App\Models\Trabajador;

use Illuminate\Database\Eloquent\Model;

class HorarioProhibido extends Model
{
    protected $table = 'horarios.horario_trabajador';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'trabajador_id', 'semestre', 'hora'
    ];
}
