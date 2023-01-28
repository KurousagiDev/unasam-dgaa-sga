<?php

namespace App\Models\Audit;

use Illuminate\Database\Eloquent\Model;

class IngresoHorario extends Model
{
    protected $table = 'audit.ingresos_horarios';
    protected $connection = 'sqlsrv';

    protected $fillable = ['perfil_id', 'perfil_type', 'ingresante_id', 'ingresante_type','correcto'];
}
