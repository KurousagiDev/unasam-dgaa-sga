<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\Escuela;
use App\Models\Sva\User;
use App\Rendimiento;
use App\Semestre;
use App\Traits\AsignaVariables;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;

class ReporteController extends Controller
{
    use AsignaVariables;

    public function index()
    {
        $semestres = Semestre::where('Semestre', '>=', '2005-1')->orderBy('Semestre', 'Desc')->get();
        return view('report.index', compact('semestres'))->withEscuelas(Escuela::where('mostrar', '1')->get());
    }

    public function normativa()
    {
        $semestre = $this->inicializarSemestre(request());
        return view('report.normativa', compact('semestre'));
    }

    public function manuales()
    {
        $semestre = $this->inicializarSemestre(request());
        return view('report.manuales', compact('semestre'));
    }

    public function sva()
    {
        return view('report.sva');
    }

    public function svaResetPassword(Request $request)
    {
        $this->validate($request, [
            'password' => 'required|confirmed'
        ]);
        $usuario = User::where('username', user()->getUsername())->first();

        if(!$usuario){
            return back()->with('status', 'No se encontró un usuario, contactarse con la Oficina General de Estudios')->with('color', 'danger');
        }

        $usuario->password = bcrypt($request->get('password'));
        $usuario->save();
        return back()->with('status', 'Contraseña cambiada')->with('color', 'mint');
    }

    public function privacidad()
    {
        return response()->file('res/privacidad.pdf');
    }

    public function miembrosDeMesa()
    {
        return view('report.miembros_de_mesa');
    }

    public function desaprobadosGeneral()
    {
        $alumnos_en_riesgo = DB::connection('sqlsrv')->select('EXEC kw_alumnos_numero_veces_g ?', [4]);
        $alumnos_en_riesgo = array_pluck($alumnos_en_riesgo, 'alumno');

        $alumnos = collect();

        foreach ($alumnos_en_riesgo as $alumno) {
            $alumno = Alumno::findOrFail($alumno);
            $curriculaAnterior = Rendimiento::select('Curricula')->where('Alumno', $alumno->alumno)
                ->where('TipoAprobado', 'M')
                ->where('Semestre', '2016-1')->firstOrFail();
            $curriculaAnterior = $curriculaAnterior->Curricula;

            $curriculaActual = $alumno->Curricula;

            $alumno->update(['Curricula' => $curriculaAnterior]);
            $alumno_bu = $alumno;
            //dd($alumno);
            $matriculas = Rendimiento::select('Semestre')->where('Alumno', $alumno->alumno)->where('TipoAprobado', 'M')
                ->where('Semestre', 'not like', '%-0')->distinct()->get();


            $cursosDesaprobadosTotal = Rendimiento::cursosDesaprobadosAlumno($alumno, config('settings')->semestre)->distinct()->get();

            $vecesDesaprobado = Rendimiento::cursosDesaprobadosAlumno($alumno, config('settings')->semestre)->where('Curricula', $alumno->Curricula)
                ->where('Escuela', $alumno->Escuela)->get();


            $cursosDesaprobados = Rendimiento::cursosDesaprobadosAlumno($alumno, config('settings')->semestre)->where('Curricula', $alumno->Curricula)
                ->where('Escuela', $alumno->Escuela)->distinct()->get();

            //dd($vecesDesaprobado->count());
            $alumno->cursos = collect(DB::connection('sqlsrv')->select('spIT_CAReporteCurricularIntegral ?,?,?', [$alumno->alumno, $alumno->Escuela, $alumno->Curricula]));
            //dd($cursosDesaprobados);
            $alumno->datos = (object)[
                'minimo' => $matriculas->min('Semestre'),
                'maximo' => $matriculas->max('Semestre'),
                'total_semestres' => $matriculas->count(),
                'total_anios' => (int)round($matriculas->count() / 2),
                'cursos_desaprobados' => $cursosDesaprobados->count(),
                'cursos_desaprobados_total' => $cursosDesaprobadosTotal->count(),
                'veces_desaprobado' => $vecesDesaprobado->count()
            ];

            $alumno->cursos_desaprobados = $alumno->cursos->filter(function ($curso) {
                $jaladosMasDeUnaVez = $curso->vez > 1 && $curso->semestre != config('settings')->semestre;
                $jaladosUnaVez = $curso->vez == 1 && $curso->semestre != config('settings')->semestre && !$curso->promedio;
                return $jaladosMasDeUnaVez || $jaladosUnaVez;

            });
            //dd($curriculaActual);
            Alumno::findOrFail($alumno->alumno)->update(['Curricula' => $curriculaActual]);

            $alumnos->push($alumno);

        }

        return PDF::loadView('pages.reportes.ficha_cuarta_matricula_general',
            compact('alumnos'))
            ->setPaper('b4')
            ->stream('Ficha de análisis académico integral, estudiantes de 4ta matrícula desaprobada.pdf');
    }

    public function indicadores()
    {
        return view('app.escuela.indicadores.index');
    }

    public function indicadores_api($semestre)
    {

        $alumnos_matriculados = Rendimiento::select(DB::raw('COUNT(DISTINCT Alumno) as alumnos,
        COUNT(DISTINCT Escuela+Curricula+Curso) as cursos, COUNT(DISTINCT Escuela) as escuelas'))
            ->where('TipoAprobado', 'M')
            ->where('Semestre', $semestre)->first();
        $docentes = DB::connection('sqlsrv')->selectOne('EXEC sga.kw_indicadores_docentes_condicion ?', [$semestre]);

        return collect([
            'alumnos_matriculados' => $alumnos_matriculados->alumnos,
            'cursos' => $alumnos_matriculados->cursos,
            'escuelas' => $alumnos_matriculados->escuelas,
            'docentes_nombrados' => $docentes->nombrados,
            'docentes_contratados' => $docentes->contratados
        ]);
    }

    public function egresados()
    {
        $semestre = $this->inicializarSemestre(request());
        $por_facultad = request()->has('facultad') ? true : false;
        if ($por_facultad) {
            $escuelas = collect(DB::connection('sqlsrv')->select('EXEC kw_facultad_alumnos_egresados_general ?', [$semestre]));
        } else {
            $escuelas = collect(DB::connection('sqlsrv')->select('EXEC kw_escuela_alumnos_egresados_general ?', [$semestre]));
        }


        return PDF::loadView('app.escuela.egresados.print', compact('escuelas', 'semestre', 'por_facultad'))->stream('Lista de alumnos egresados por ' . ($por_facultad ? 'facultad' : 'programa de estudio') . ' - ' . $semestre . '.pdf');

    }
}
