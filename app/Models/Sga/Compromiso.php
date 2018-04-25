<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Compromiso extends Model
{
    protected $table = 'sga.compromisos';
    protected $connection = 'sqlsrv';

    public function compromisos_por_alumno()
    {
        return $this->hasMany(CompromisoAlumno::class);
    }
}
