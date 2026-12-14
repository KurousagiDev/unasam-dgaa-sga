<?php

namespace App\Models\Horario;

use App\Models\Maestros\Ambiente;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table = 'horarios.cursos';
    protected $connection = 'sqlsrv';

    public function ambientes()
    {
       return $this->belongsToMany(Ambiente::class, 'horarios.ambiente_curso', 'curso_id', 'curso_id');
    }
}
