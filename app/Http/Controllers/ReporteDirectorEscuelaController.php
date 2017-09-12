<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\CursoProgramado;
use App\Escuela;
use App\Rendimiento;
use App\Semestre;
use Illuminate\Http\Request;
use DB;
use PDF;

use App\Http\Requests;

class ReporteDirectorEscuelaController extends Controller
{
    public function mismoDocente(Request $request)
    {
        if ($request->wantsJson() || $request->ajax()) {
            //  $veces = $request->has('veces') ? $request->get('veces') : 3;
            $escuela = $request->has('escuela') ? $request->get('escuela') : '25';

            $alumnos = $this->getAlumnosVeces($escuela);

            array_map(function ($alumno) {
                $alumno->nombres = utf8_encode($alumno->nombres);
                $alumno->curso = utf8_encode($alumno->curso);
                $alumno->docente = utf8_encode($alumno->docente);
                return $alumno;
            }, $alumnos);

            return response([
                'alumnos' => $alumnos
            ], 200);
        }
        return view('pages.reportes.mismodocente')->withEscuelas(user()->escuelas);
    }

    /**
     * Devuela la lista de alumnos que desaprobaron cursos un número de veces
     *
     * @param $escuela
     * @return mixed
     * @internal param $veces
     */
    private function getAlumnosVeces($escuela)
    {
        return DB::connection('sqlsrv')->select('EXEC kw_alumnos_mismo_docente_alternativas ?', [sprintf('%02d', $escuela)]);
    }

    /**
     * Retorna la pagina principal de alternativas de docentes //index
     *
     * @param Escuela $escuela
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function  alternativasMismoDocente(Escuela $escuela)
    {
        $alternativas_curso = collect(DB::connection('sqlsrv')->select('EXEC kw_alumnos_mismo_alternativas_curso ?', [$escuela->getId()]));

        $alternativas_curso->map(function ($curso) {
            $curso->docente = utf8_encode($curso->docente);
            $curso->nombre_curso = utf8_encode($curso->nombre_curso);
            $curso->escuela = utf8_encode($curso->escuela);

            return $curso;
        });

        $alternativas_docente = collect(DB::connection('sqlsrv')->select('EXEC kw_alumnos_mismo_alternativas_docente ?', [$escuela->getId()]));

        $alternativas_docente->map(function ($curso) {
            $curso->docente = utf8_encode($curso->docente);
            $curso->nombre_curso = utf8_encode($curso->nombre_curso);
            $curso->escuela = utf8_encode($curso->escuela);

            return $curso;
        });
        $escuelas = user()->escuelas()->orderBy('Nombre', 'Asc')->get();
        return view('pages.director_escuela.alternativas_mismodocente.create',
            compact('alternativas_curso', 'alternativas_docente', 'escuelas', 'escuela'));
    }

    /**
     * Retorna el reporte de alumnos con riesgo académico
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return mixed
     */
    public function riesgoAcademico(Escuela $escuela, Request $request)
    {
        $criterio_ordenar = $request->has('criterio') ? $request->get('criterio') : 'nombres';
        $veces = $request->has('veces') ? $request->get('veces') : '4';
        $incluir_docentes = $request->has('docentes') ? true : false;
        $excel = $request->has('excel') ? true : false;
        $solo_matriculados = $request->has('matriculados') ? true : false;
        $alumnos = collect(DB::connection('sqlsrv')->select('EXEC kw_alumnos_numero_veces_20162 ?,?', [$veces, $escuela->getId()]));
        $alumnos = $alumnos->sortBy($criterio_ordenar);
        $semestre = config('settings')->semestre;
        $index = 0;

        $alumnos->map(function ($alumno) use ($semestre, $incluir_docentes) {
            $rendimiento = Rendimiento::where('alumno', $alumno->alumno)->where('semestre', '2017-1')
                ->where('curso', $alumno->codigo_curso)->first();

            if ($incluir_docentes) {
                if ($rendimiento) {
                    $curso_programado = CursoProgramado::findOrFail($rendimiento->cursoprogramado());
                    $alumno->docente = $curso_programado->trabajadorteoria ? utf8_encode($curso_programado->trabajadorteoria->NombreCompleto) : '- No asignado -';
                   // $alumno->docente = $rendimiento->cursoprogramado();
                } else {
                    $alumno->docente = '- No matriculado -';
                }
            } else {
                $alumno->docente = '';
            }
            $alumno->esta_matriculado = $rendimiento;

            return $alumno;
        });

        $pdf = PDF::loadView('pages.director_escuela.riesgo_academico.show',
            compact('alumnos', 'escuela', 'semestre', 'index', 'solo_matriculados', 'incluir_docentes', 'excel'))->setOption('footer-center', 'P-[page]');

        if ($incluir_docentes) {
            $pdf->setOrientation('landscape');
        }

        if ($excel) {
            return view('pages.director_escuela.riesgo_academico.show',
                compact('alumnos', 'escuela', 'semestre', 'index', 'solo_matriculados', 'incluir_docentes', 'excel'));
        }
        return $pdf->stream('Alumnos en riesgo académico - ' . $semestre . '.pdf');
    }

    /**
     * Muestra el reporte de alternativas de mismo docente
     *
     * @param Escuela $escuela
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function  alternativasMismoDocenteShow(Escuela $escuela)
    {
        $alternativas_curso = collect(DB::connection('sqlsrv')->select('EXEC kw_alumnos_mismo_alternativas_curso ?', [$escuela->getId()]));

        $alternativas_curso->map(function ($curso) {
            $curso->docente = utf8_encode($curso->docente);
            $curso->nombre_curso = utf8_encode($curso->nombre_curso);
        });

        $alternativas_docente = collect(DB::connection('sqlsrv')->select('EXEC kw_alumnos_mismo_alternativas_docente ?', [$escuela->getId()]));

        $alternativas_docente->map(function ($curso) {
            $curso->docente = utf8_encode($curso->docente);
            $curso->nombre_curso = utf8_encode($curso->nombre_curso);
        });
        $semestre = config('settings')->semestre;
        //   $index = 0;
        return PDF::loadView('pages.director_escuela.alternativas_mismodocente.show',
            compact('alternativas_curso', 'alternativas_docente', 'escuela', 'semestre'))->setOption('footer-center', 'P-[page]')
            ->stream('Alternativas docentes - ' . $escuela->nombre . '.pdf');;
    }

}
