<?php

namespace App\Models\Evaluacion;

use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model
{
    protected $table = 'evaluaciones.evaluaciones';
    protected $connection = 'sqlsrv';

    public function progresos()
    {
        return $this->hasMany(Progreso::class);
    }
    public function preguntas()
    {
        return $this->hasMany(Pregunta::class);
    }
}
