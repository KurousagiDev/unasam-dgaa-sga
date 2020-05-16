<?php

namespace App\Models\Sga\Departamento;

use Illuminate\Database\Eloquent\Model;

class NotificacionIncumplimiento extends Model
{
    protected $table = 'sga.notificacion_incumplimientos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'trabajador_id', 'semestre', 'motivo_notificacion', 'notificado', 'mensaje', 'url', 'notificador_id', 'notificador_type', 'corregido', 'color'
    ];

    protected $casts = [
        'corregido' => 'boolean'
    ];
    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public function scopePendientes($query)
    {
        return $query->where('corregido', false);
    }

    public function scopeRecientes($query)
    {
        return $query->where('semestre', config('settings.semestre'));
    }

    public function notificador()
    {
        return $this->morphTo();
    }
}
