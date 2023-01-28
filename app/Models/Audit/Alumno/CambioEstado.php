<?php

namespace App\Models\Audit\Alumno;

use Illuminate\Database\Eloquent\Model;

class CambioEstado extends Model
{
    protected $table = 'audit.cambios_estado_alumnos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'alumno_id', 'estado_original_id', 'podia_matricularse', 'estado_nuevo_id', 'puede_matricularse', 'user_id', 'user_type'
    ];
}
