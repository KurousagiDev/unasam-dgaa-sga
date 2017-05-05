<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RendimientoEliminado extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Rendimiento_Eliminados';
    protected $primaryKey = 'Rendimiento';

    public function datos_alumno ()
    {
        $this->belongsTo(Alumno::class, 'Alumno','Alumno');
    }
}
