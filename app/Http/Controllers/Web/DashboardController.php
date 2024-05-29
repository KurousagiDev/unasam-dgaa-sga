<?php

namespace App\Http\Controllers\Web;

use App\Alumno;
use App\Models\Indicadores\Campus\UsoDiario;
use App\Rendimiento;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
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

    public function jefe_oci(Request $request)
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
        return view('app.dashboard.jefe_oci', compact('datos', 'semestre'));
    }

    public function jefatura(Request $request)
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
        $datos->docentes = $docentes->total;


        $usos = UsoDiario::get();
        $alumnos = collect();
        $docentes = collect();
        foreach ($usos as $uso){
            $alumnos->push([Carbon::parse($uso->dia)->day, (int)$uso->alumnos]);
            $docentes->push([Carbon::parse($uso->dia)->day, (int)$uso->docentes]);
        }
        $datos->docentes_usuarios = DB::connection('pgsql')->selectOne("SELECT COUNT(DISTINCT codigo) AS docentes FROM sga.kw_escuela_docentes_usan_campus_todos(?)", [$semestre]);
        $datos->alumnos_usuarios = DB::connection('pgsql')->selectOne("SELECT COUNT(DISTINCT codigo) AS alumnos FROM sga.kw_escuela_alumnos_usan_campus_todos(?)", [$semestre]);

        $datos->docentes_usuarios = $datos->docentes_usuarios->docentes?:0;
        $datos->alumnos_usuarios = $datos->alumnos_usuarios->alumnos?:0;
        return view('app.dashboard.jefatura', compact('datos', 'semestre', 'alumnos', 'docentes', 'usos'));
    }

    public function coordinador (Request $request)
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
        $datos->docentes = $docentes->total;


        $usos = UsoDiario::get();
        $alumnos = collect();
        $docentes = collect();
        foreach ($usos as $uso){
            $alumnos->push([Carbon::parse($uso->dia)->day, (int)$uso->alumnos]);
            $docentes->push([Carbon::parse($uso->dia)->day, (int)$uso->docentes]);
        }
        /*
        $datos->docentes_usuarios = DB::connection('pgsql')->selectOne("SELECT COUNT(DISTINCT codigo) AS docentes FROM sga.kw_escuela_docentes_usan_campus_todos(?)", [$semestre]);
        $datos->alumnos_usuarios = DB::connection('pgsql')->selectOne("SELECT COUNT(DISTINCT codigo) AS alumnos FROM sga.kw_escuela_alumnos_usan_campus_todos(?)", [$semestre]);

        $datos->docentes_usuarios = $datos->docentes_usuarios->docentes?:0;
        $datos->alumnos_usuarios = $datos->alumnos_usuarios->alumnos?:0;*/
        
        $datos->docentes_usuarios = 0;
        $datos->alumnos_usuarios = 0;
        return view('app.dashboard.coordinador', compact('datos', 'semestre', 'alumnos', 'docentes', 'usos'));
    }
}
