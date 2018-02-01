<?php

namespace App\Http\Controllers\Nivelacion\Escuela;

use App\Alumno;
use App\Boleta;
use App\Fundado;
use App\Http\Requests\MatriculaRequest;
use App\Rendimiento;
use App\Semestre;
use App\Traits\AsignaVariables;
use DB;
use PDF;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class DisponibilidadMatriculaController extends Controller
{
    use AsignaVariables;

    public function index(Alumno $alumno, MatriculaRequest $request)
    {

        if (guard() == 'alumno') {
            abort(403);
            // return redirect(route('alumno.matricula.index', $alumno));
        }
        if (user()->esConsultas()) {
            abort(403);
        }

        $semestre = $this->inicializarSemestre($request);

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_cursos_faltantes_nivelacion ?,?,?,?,?,?,?', [
            $alumno->getId(), $alumno->Escuela, $alumno->Curricula, $semestre, 'E', 'A', 'Z'
        ]));

        $cursos->map(function ($curso) use ($semestre, $alumno) {
            $curso->nombre = utf8_encode($curso->nombre);
            $curso->nombrecompleto = utf8_encode($curso->nombrecompleto);
            $curso->nombreescuela = utf8_encode($curso->nombreescuela);
            $curso->correlativo = utf8_encode($curso->correlativo);
            $rendimiento = Rendimiento::where('Alumno', $curso->alumno)->where('Semestre', $semestre)
                ->where('Curso', $curso->curso)->first();
            $curso->rendimiento = $rendimiento ? $rendimiento->Rendimiento : 0;
            $curso->modificable = $rendimiento ? $rendimiento->modificable : true;
            $curso->seccion = $rendimiento ? $rendimiento->Seccion . '-' . $rendimiento->Grupo : '1-1';
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                ->where('Curso', $curso->curso)
                ->where('Semestre', '>=', '2015-1')
                ->where('Semestre', '!=', '2017-0')
                ->where('Semestre', '!=', $semestre)
                ->count();

            if ($curso->veces >= 3) {
                if (!$alumno->reconsiderado && !$alumno->reintegrado()) {
                    $alumno->update([
                        'Activo' => 0,
                        'razon_desactivado' => '2018-0. Situacion academica en proceso de normalizacion. (' . $curso->veces . ')',
                        'matricula_especial' => 1
                    ]);
                }
            }
            //   $curso->grupos = collect(DB::connection('sqlsrv')->select('EXEC kw_secciones_programadas ?,?,?,?,?,?',
            //      [$alumno->Sede, $alumno->Escuela, $alumno->Curricula, $curso->curso, $semestre, 'B']));
            return $curso;
        });

        $cursos = (object)$cursos;
        $semestreoriginalEstudiante = $alumno->rendimientosSinCurriculaSinSemestre()->select('Semestre', 'Alumno')->where('TipoAprobado', 'M')
            ->distinct()->orderBy('Semestre', 'ASC')->first();

        $semestreoriginalEstudiante = $semestreoriginalEstudiante ? $semestreoriginalEstudiante->Semestre : '2017-2';
        $semestreoriginalEstudiante = $alumno->SemestreIngreso ? $alumno->SemestreIngreso : $semestreoriginalEstudiante;

        $ciclo_maximo = Semestre::select('Semestre')->where('Semestre', '>=', $semestreoriginalEstudiante)
            ->where('Semestre', 'NOT LIKE', '%-0')->where('Semestre', '<', $semestre)->where('Activo', 1)->distinct()->count();

        $boleta_matricula = Boleta::where('alumno', $alumno->getId())->where('semestre', $semestre)->where('tipo', 'M')->first();
        $boletas_creditos = Boleta::where('alumno', $alumno->getId())->where('semestre', $semestre)->where('tipo', 'C')->get();

        list($promedios, $creditos_posibles) = $this->getPromedioAnterior($alumno, $semestre);


        if ($alumno->reconsiderado || $alumno->reintegrado()) {
            $alumno->matricula_condicionada = true;
            return view('app.nivelacion.alumnos.disponibilidad.index',
                compact('cursos', 'semestre', 'alumno', 'ciclo_maximo', 'promedios', 'creditos_posibles'));
        }
        if ($alumno->matricula_especial) {
            return abort(403, 'Situación académica en proceso de normalización, ley 30220.');
            return view('app.nivelacion.alumnos.matricula.create_alt',
                compact('cursos', 'alumno', 'ciclo_maximo', 'boleta_matricula', 'boletas_creditos'));
        }

        $alumno->matricula_condicionada = false;

        return view('app.nivelacion.alumnos.disponibilidad.index',
            compact('cursos', 'semestre', 'alumno', 'ciclo_maximo', 'promedios', 'creditos_posibles'));
    }

    private function getPromedioAnterior(Alumno $alumno, $semestre)
    {
        $promedios = DB::connection('sqlsrv')->select("exec spIT_CAPromedioAnteriorNuevisimo ?,?,?,?", [$alumno->alumno, $alumno->Escuela, $alumno->Curricula, $semestre])[0];
        //dd($creditos_aprobados);


        $creditos_posibles = $promedios->creditosaprobados > 11 ? ($promedios->promediosemestreanterior >= 13 ? 25 : 24) : 11;

        if ($alumno->forzar_regular == 1) {
            $creditos_posibles = $creditos_posibles > 24 ? $creditos_posibles : 24;
        }
        if ($alumno->forzar_regular == 2) {
            $creditos_posibles = 25;
        }
        if ($alumno->forzar_regular == 3) {
            $creditos_posibles = 29;
            return array($promedios, $creditos_posibles);
        }

        return array($promedios, $creditos_posibles);
    }


}
