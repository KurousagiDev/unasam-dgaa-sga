<?php

namespace App\Http\Controllers\Web;

use App\Alumno;
use App\Rendimiento;
use App\Traits\AsignaVariables;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use stdClass;

class DashboardController extends Controller
{
    use AsignaVariables;

    public function admin(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);


        $datos = new stdClass;

        $matriculas = Rendimiento::select(DB::raw('COUNT(DISTINCT Alumno) as alumnos,
        COUNT(DISTINCT Escuela+Curricula+Curso) as cursos, COUNT(DISTINCT Escuela) as escuelas'))
            ->where('TipoAprobado', 'M')
            ->where('Semestre', $semestre)->first();
        $datos->cursos_aperturados = $matriculas->cursos;
        $datos->escuelas_con_cursos = $matriculas->escuelas;
        $datos->alumnos_matriculados = $matriculas->alumnos;

        $docentes = DB::connection('sqlsrv')->selectOne('EXEC sga.kw_indicadores_docentes_condicion ?', [$semestre]);

        $datos->docentes_nombrados = $docentes->nombrados;
        $datos->docentes_contratados = $docentes->contratados;
        $datos->docentes = $docentes->contratados + $docentes->nombrados;
        return view('app.dashboard.admin', compact('datos', 'semestre'));
    }
}
