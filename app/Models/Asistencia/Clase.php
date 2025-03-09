<?php

namespace App\Models\Asistencia;

use Illuminate\Database\Eloquent\Model;

class Clase extends Model
{
    protected $table = 'asistencia.clases';
    protected $connection = 'sqlsrv';
    public $timestamps = false;

    protected $fillable = [
        'tema', 'fechaini', 'fechafin', 'estado', 'regularizado'
    ];

    

    
    public function alumnos()
    {
        return $this->belongsToMany(\App\Alumno::class, 'asistencia.asistencias', 'clase_id', 'alumno')
            ->withPivot('estado', 'id');
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function cronograma()
    {
        return $this->belongsTo(Cronograma::class);
    }
}
