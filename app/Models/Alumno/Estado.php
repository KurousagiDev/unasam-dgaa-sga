<?php

namespace App\Models\Alumno;

use App\Alumno;
use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    protected $table = 'sga.estado_alumnos';
    protected $connection = 'sqlsrv';
    protected $casts = [
        'puede_matricularse' => 'boolean',
        'empadronado' => 'boolean',
        'esta_matriculado' => 'boolean'
    ];

    protected $fillable = [
        'puede_matricularse', 'tipo_matricula', 'estado_id', 'alumno_id'
    ];

    protected $hidden = ['created_at', 'updated_at'];

    protected $appends = ['vigente'];

    public function detalle_estado()
    {
        return $this->belongsTo(DetalleEstado::class, 'estado_id');
    }

    public function getVigenteAttribute()
    {
        if ($this->semestre == config('settings.semestre')) {
            return true;
        }
        return false;
    }


    public function alumno ()
    {
        return $this->belongsTo(Alumno::class);
    }
}
