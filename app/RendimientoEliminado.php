<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RendimientoEliminado extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Rendimiento_Eliminados';
    protected $primaryKey = 'Rendimiento';

    public $timestamps = false;

    protected $guarded = ['id','alumno'];

    public function datos_alumno()
    {
        return $this->belongsTo(Alumno::class, 'Alumno', 'Alumno');
    }

    public function curso()
    {
        return $this->hasOne('App\Curso', 'Curso', 'Curso')
            ->where('Escuela', $this->Escuela)
            ->where('Curricula', $this->Curricula);
    }
}
