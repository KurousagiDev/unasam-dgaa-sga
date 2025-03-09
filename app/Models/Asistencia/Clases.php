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
        'numero_semana','fecha_inicio', 'fecha_fin', 'validado','tema','sesion_id','estado','ambiente','validador_id','validador_type',
        'tema_programado','fecha_ingreso','alumno','observacion','regularizado','justificacion','fecha_regularizacion',
        'num_regularizacion'
    ];

    protected $casts = [
        'validado' => 'boolean',
        'regularizado' => 'boolean',
        'validador_id' => 'string',
    ];

    public function alumnos()
    {
        return $this->belongsToMany(\App\Alumno::class, 'asistencia.inasistencias', 'clase_id', 'alumno')
            ->withPivot('estado', 'id');
    }

    public function inasistencias()
    {
        return $this->hasMany(Inasistencias::class,'clase_id');
    }

    public function sesion()
    {
        return $this->belongsTo(Sesiones::class,'sesion_id');
    }
    public function reprogramaciones()
    {
        return $this->hasMany(ClaseReprogramada::class,'clase_id');
    }
    public function reprogramacion(){
        return $this->hasOne(ClaseReprogramada::class, 'clase_id')->orderBy('created_at','desc');
    }


}
