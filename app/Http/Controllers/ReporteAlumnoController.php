<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\Aplazado;
use App\CursoProgramado;
use App\Rendimiento;
use App\Formula;
use App\Nota;
use App\Semestre;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Support\Facades\DB;

class ReporteAlumnoController extends Controller
{
    public function notas2(Alumno $alumno, Semestre $semestre)
    {
        $cursos_programados = Rendimiento::cursosProgramados($alumno, $semestre)->pluck('CursoProgramado');

        $cursos = CursoProgramado::whereIn('CursoProgramado', $cursos_programados)->get();

        $cursos->map(function ($curso) {
            $variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', 0)->get();
            $variables->map(function ($variable) {
                $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get()->toArray();
            });
            $curso->variables = $variables;
        });
        //    dd($cursos);


        $formulas = Formula::whereIn('curso_programado_id', $cursos_programados)->where('tipo', '1')->get();
        $notas = Nota::whereIn('formula_id', $formulas->pluck('id'))->where('alumno', $alumno->id)->get();

        $formulas->map(function ($formula) use ($notas, $alumno) {
            $nota_bd = $notas->whereLoose('alumno', $alumno->id)->whereLoose('formula_id', $formula->id)->first();
            $formula->valor = $nota_bd ? $nota_bd->valor : 21;
            $formula->nota = $formula->valor * $formula->peso;
        });


        return PDF::loadView('pages.alumno.notas.show', compact('notas', 'semestre', 'alumno', 'cursos', 'formulas'))
            ->setPaper('a4')
            ->stream('Boleta de notas - ' . $alumno->id);
    }


    public function cuartaMatricula(Alumno $alumno)
    {
        $matriculas = Rendimiento::select('Semestre')->where('Alumno', $alumno->alumno)->where('TipoAprobado', 'M')
            ->where('Curricula', $alumno->Curricula)->where('Escuela', $alumno->Escuela)
            ->where('Semestre', 'not like', '%-0')->distinct()->get();

dd($matriculas);
        $cursosDesaprobadosTotal = Rendimiento::cursosDesaprobadosAlumno($alumno, config('settings')->semestre)->distinct()->get();

        $vecesDesaprobado = Rendimiento::cursosDesaprobadosAlumno($alumno, config('settings')->semestre)->where('Curricula', $alumno->Curricula)
            ->where('Escuela', $alumno->Escuela)->get();


        $cursosDesaprobados = Rendimiento::cursosDesaprobadosAlumno($alumno, config('settings')->semestre)->where('Curricula', $alumno->Curricula)
            ->where('Escuela', $alumno->Escuela)->distinct()->get();

        //dd($vecesDesaprobado->count());
        $cursos = collect(DB::connection('sqlsrv')->select('spIT_CAReporteCurricularIntegral ?,?,?', [$alumno->alumno, $alumno->Escuela, $alumno->Curricula]));
        //dd($cursosDesaprobados);

        $datos = (object)[
            'minimo' => $matriculas->min('Semestre'),
            'maximo' => $matriculas->max('Semestre'),
            'total_semestres' => $matriculas->count(),
            'total_anios' => (int)round($matriculas->count() / 2),
            'cursos_desaprobados' => $cursosDesaprobados->count(),
            'cursos_desaprobados_total' => $cursosDesaprobadosTotal->count(),
            'veces_desaprobado' => $vecesDesaprobado->count()
        ];
        $cursos_desaprobados = $cursos->filter(function ($curso) {
            $jaladosMasDeUnaVez = $curso->vez > 1 && $curso->semestre != config('settings')->semestre;
            $jaladosUnaVez = $curso->vez == 1 && $curso->semestre != config('settings')->semestre && !$curso->promedio;
            return $jaladosMasDeUnaVez || $jaladosUnaVez;

        });

        return PDF::loadView('pages.reportes.ficha_cuarta_matricula', compact('alumno', 'datos', 'cursos', 'cursos_desaprobados'))
            ->setPaper('a4')
            ->stream('Ficha de datos de cuarta matrícula - ' . $alumno->NombreCompleto);
    }

    public function notas(Alumno $alumno, Semestre $semestre)
    {
        $cursos_programados = Rendimiento::cursosProgramados($alumno, $semestre)->pluck('CursoProgramado');

        $cursos = CursoProgramado::whereIn('CursoProgramado', $cursos_programados)->get();

        $cursos->map(function ($curso) use ($alumno) {
            $formulas = Formula::where('curso_programado_id', $curso->CursoProgramado)->lists('id');
            $notas_bd = Nota::whereIn('formula_id', $formulas)->where('alumno', $alumno->getId())->get();

            $variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', 0)->get();
            $variables->map(function ($variable) {
                $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get();
                $variable->valor = 22;
                return $variable;
            });

            $variables = $this->getNotas($alumno, $variables, $notas_bd)[0]['variables'];
            $peso = 0;
            $suma = 0;

            foreach ($variables as $key => $variable) {
                if ($variable['tipo'] == 0) {
                    $peso = 0;
                    $suma = 0;
                    foreach ($variable['detalles'] as $detalle) {
                        if ($detalle->valor <= 20) {
                            $peso = $peso + $detalle->peso;
                            $suma = $suma + $detalle->peso * $detalle->valor;
                        } else {
                            $peso = $peso + $detalle->peso;
                            $suma = $suma + $detalle->peso * 0;
                        }
                    }
                    $variable['valor'] = ($peso != 0) ? $suma / $peso : 21;
                }
                if ($variable['variable_id'] == 0) {

                    if ($variable['valor'] <= 20) {
                        $peso = $peso + $variable['peso'];
                        $suma = $suma + $variable['peso'] * $variable['valor'];
                    } else {
                        $peso = $peso + $variable['peso'];
                        $suma = $suma + $variable['peso'] * 0;
                    }
                }
            }


            $curso->promedio = ($peso != 0) ? ($suma / $peso) : 'No calculable';

            $curso->variables = $variables;
            $curso->sustitutorio = Aplazado::where('alumno', $alumno->id)->where('curso_programado_id', $curso->CursoProgramado)->first();
            return $curso;
        });

        $formulas = Formula::whereIn('curso_programado_id', $cursos_programados)->where('tipo', '1')->get();
        $notas = Nota::whereIn('formula_id', $formulas->pluck('id'))->where('alumno', $alumno->id)->get();

        $formulas->map(function ($formula) use ($notas, $alumno) {
            $nota_bd = $notas->whereLoose('alumno', $alumno->id)->whereLoose('formula_id', $formula->id)->first();
            $formula->valor = $nota_bd ? $nota_bd->valor : 21;
            $formula->nota = $formula->valor * $formula->peso;
        });


        return PDF::loadView('pages.alumno.notas.show2', compact('notas', 'semestre', 'alumno', 'cursos', 'formulas'))
            ->setPaper('a4')
            ->stream('Boleta de notas - ' . $alumno->id);
    }

    public function getNotas($alumno, $variables, $notas_bd, $curso = '')
    {
        $notas = [];
        $nota = [];
        $nota['alumno'] = $alumno->id;
        $nota['nombre_alumno'] = $alumno->NombreCompleto;
        $nota['variables'] = [];
        if ($curso) {
            $aplazado = Aplazado::where('alumno', $alumno->id)->where('curso_programado_id', $curso->CursoProgramado)->first();
            $nota['sustitutorio'] = $aplazado ? $aplazado->sustitutorio : '--';
            $nota['nota_id'] = $aplazado ? $aplazado->nota_id : '0';
            $nota['variable_sustituida'] = $aplazado ? $aplazado->variable : '--';
            $nota['aplazado'] = $aplazado ? $aplazado->aplazado : '--';
        }

        foreach ($variables as $key2 => $variable) {
            array_push($nota['variables'], $variable);
        }

        array_push($notas, $nota);


        foreach ($notas as $key => $nota) {
            foreach ($nota['variables'] as $key2 => $variable) {
                if ($variable['tipo'] == 1) {
                    $nota_bd = $notas_bd->whereLoose('formula_id', $variable['id'])->whereLoose('alumno', $nota['alumno'])->first();
                    $notas[$key]['variables'][$key2]['valor'] = $nota_bd ? $nota_bd->valor : 21;
                    $notas[$key]['variables'][$key2]['nota_id'] = $nota_bd ? $nota_bd->id : 0;
                    $notas[$key]['variables'][$key2]['modificable'] = $nota_bd ? $nota_bd->modificable : 0;
                } else {
                    foreach ($variable['detalles'] as $key3 => $detalle) {
                        $nota_bd = $notas_bd->whereLoose('formula_id', $detalle['id'])->whereLoose('alumno', $nota['alumno'])->first();
                        $notas[$key]['variables'][$key2]['detalles'][$key3]['valor'] = $nota_bd ? $nota_bd->valor : 21;
                        $notas[$key]['variables'][$key2]['detalles'][$key3]['nota_id'] = $nota_bd ? $nota_bd->id : 21;
                        $notas[$key]['variables'][$key2]['detalles'][$key3]['modificable'] = $nota_bd ? $nota_bd->modificable : 0;
                        $nota_bd = 0;
                    }
                }
            }
        }
        return $notas;
    }
}

/**
 * TODO
 *
 * Ficha del estudiante Titulo: Ficha de Datos Informativos del Estudiante
 * DIR Escuela, Decanos, Deir de departamento
 * 1 creidot 1 teoria y 1 credito = 2 practica
 */
