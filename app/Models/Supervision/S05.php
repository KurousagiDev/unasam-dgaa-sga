<?php

namespace App\Models\Supervision;

use Illuminate\Database\Eloquent\Model;

class S05 extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'supervisiones.s05s';

    protected $fillable =
        [
            'numero_supervision', 'semestre', 'fecha', 'tipo_clases_programadas', 'tema', 'matriculados', 'asistentes', 'clase_id', 'ambiente_id', 'departamento_id', 'supervisor_id', 'supervisor_type', 'trabajador_id', 'nombre_monitor'
        ];
}
