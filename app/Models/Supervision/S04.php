<?php

namespace App\Models\Supervision;

use Illuminate\Database\Eloquent\Model;
use App\Models\Asistencia\Clases;

class S04 extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'supervisiones.s04s';

    protected $fillable =
        [
            'numero_supervision', 'semestre', 'fecha', 'tipo_clases_programadas', 'tema', 'tema_correcto', 'matriculados', 'asistentes', 'docente_ubicado',
            'observaciones', 'otra_ocurrencia', 'docente_suplantado', 'clase_id', 'ambiente_id', 'departamento_id', 'supervisor_id', 'supervisor_type', 'trabajador_id', 'nombre_monitor'
        ];

        public function clase()
        {
            return $this->belongsTo(Clases::class, 'clase_id');
        }
}
