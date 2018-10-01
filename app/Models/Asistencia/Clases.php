<?php

namespace App\Models\Asistencia;

use Illuminate\Database\Eloquent\Model;
use DB;
class Clases extends Model
{
    protected $table = 'asistencia.clases';
    protected $connection = 'sqlsrv';
    public $timestamps = false;

    protected $fillable = [
        'numero_semana','fecha_inicio', 'fecha_fin', 'validado','tema','sesion_id','estado','ambiente','validador_id','validador_type'
    ];

    public function alumnos()
    {
        return $this->belongsToMany(\App\Alumno::class, 'asistencia.inasistencias', 'clase_id', 'alumno')
            ->withPivot('estado', 'id');
    }

    public function asistencias()
    {
        return $this->hasMany(Inasistencias::class);
    }

    public function cronograma()
    {
        return $this->belongsTo(Sesiones::class);
    }


}
