<?php

namespace App\Models\Sga\Departamento;

use Illuminate\Database\Eloquent\Model;

class NotificacionIncumplimiento extends Model
{
    protected $table = 'sga.notificacion_incumplimientos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'trabajador_id', 'semestre', 'motivo_notificacion', 'notificado', 'mensaje'
    ];
}
