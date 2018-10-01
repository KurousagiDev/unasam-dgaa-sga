<?php

namespace App\Models\Asistencia;

use Illuminate\Database\Eloquent\Model;

class Inasistencias extends Model
{
    protected $table = 'asistencia.inasistencias';
    protected $connection = 'sqlsrv';
    protected $timestamp=false;
    protected $fillable = [
        'alumno_id', 'justificado', 'clase_id'
    ];


    public function datosalumno()
    {
        return $this->belongsTo(\App\Alumno::class, 'alumno');
    }
}
