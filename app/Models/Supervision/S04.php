<?php

namespace App\Models\Supervision;

use Illuminate\Database\Eloquent\Model;

class S04 extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'supervisiones.s04s';

    protected $fillable =
        [
            'numero_supervision', 'semana', 'semestre', 'fecha', 'tipo_clases_programadas', 'modalidad', 'tema', 'tema_correcto', 'matriculados', 'asistentes', 'docente_ubicado',
            'tiene_licencia', 'horario_modificado', 'docente_suplantado', 'clase_id', 'ambiente_id', 'departamento_id', 'supervisor_id', 'supervisor_type', 'trabajador_id'
        ];
}
