<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Resolucion extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'sga.resoluciones';

    protected $fillable = [
        'motivo', 'fecha_resolucion', 'numero_resolucion', 'descripcion', 'ejecutado', 'fecha_ejecucion', 'semestre'
    ];

    protected $dates = [
        //'fecha_resolucion', 'fecha_ejecucion'
    ];

    protected $casts = [
        'ejecutado' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Relacióna sga.alumno_resolucion */

    public function alumnos()
    {
        return $this->belongsToMany(Alumno::class, 'sga.alumno_resolucion', 'resolucion_id', 'alumno_id');
    }
}
