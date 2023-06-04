<?php

namespace App\Models\Audit;

use Illuminate\Database\Eloquent\Model;

class CargaModificada extends Model
{
    protected $table = 'audit.cargas_modificadas';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'curso_programado_id', 'curso_programado_type',
        'docente', 'seccion', 'grupo', 'tipo', 'docente_acta',
        'docente_nuevo', 'seccion_nuevo', 'grupo_nuevo', 'tipo_nuevo', 'docente_acta_nuevo',
        'modificador_type', 'modificador_id', 'ip'
    ];
}
