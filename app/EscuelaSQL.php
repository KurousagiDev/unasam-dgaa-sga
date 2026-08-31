<?php

namespace App;

use App\Models\Alumno\Dni;
use App\Models\Asistencia\ClaseReprogramada;
use App\Models\Sga\ConstanciaNoPresencial;
use App\Models\Sga\EscuelaCiclo;
use App\Models\Sga\Horario;
use App\Models\Sga\MinimoCicloAlumno;
use App\Models\Sga\PlanEstudio;
use App\Models\Sga\Proceso;
use App\Models\Sga\ValidacionCursoSemestre;
use DB;
use Illuminate\Database\Eloquent\Model;


class EscuelaSQL extends Model
{

    protected $connection = 'sqlsrv';
    protected $table = 'Escuela';
    protected $primaryKey = 'Escuela';
    public $timestamps = false;
}
