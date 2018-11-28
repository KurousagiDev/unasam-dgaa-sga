<?php

namespace App\Models\Indicadores;

use App\DepartamentoAcademico;
use App\Facultad;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    protected $table = 'indicadores.horas_docentes';
    protected $connection = 'sqlsrv';

    public function facultad()
    {
        return $this->belongsTo(Facultad::class);
    }

    public function departamento_academico()
    {
        return $this->belongsTo(DepartamentoAcademico::class, 'departamento_id');
    }
}
