<?php

namespace App\Models\Audit\Alumno;

use Illuminate\Database\Eloquent\Model;

class CambioGrupo extends Model
{
    protected $table = 'audit.alumno_cambio_grupos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'rendimiento_id', 'seccion_inicial', 'grupo_inicial', 'seccion_nueva', 'grupo_nueva', 'modificador_id', 'modificador_type', 'fecha_modificacion'
    ];


}
