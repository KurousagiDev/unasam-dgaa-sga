<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\Aplazado;
use App\CursoProgramado;
use App\Http\Requests\MatriculaRequest;
use App\Rendimiento;
use App\Formula;
use App\Nota;
use App\Semestre;
use PDF;

use App\Http\Requests;
use Illuminate\Support\Facades\DB;

class ReporteAlumnoController extends Controller
{
    public function notas2(Alumno $alumno, Semestre $semestre, MatriculaRequest $request)
    {
        if(user()->esConsultas()){
            abort(403);
        }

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

    public function analisisAcademico(Alumno $alumno, Semestre $semestre, MatriculaRequest $request)
    {

        if(user()->esConsultas()){
            abort(403);
        }

        $curriculaAnterior = Rendimiento::select('Curricula')->where('Alumno', $alumno->alumno)
            ->where('TipoAprobado', 'M')
            ->whereIn('Semestre', ['2016-1', '2015-2', '2015-1', '2014-2'])->firstOrFail();
        $curriculaAnterior = $curriculaAnterior->Curricula;

        $curriculaActual = $alumno->Curricula;
        //$alumno->update(['Curricula' => $curriculaAnterior]);
        //dd($alumno);
        $matriculas = Rendimiento::select('Semestre')->where('Alumno', $alumno->alumno)->where('TipoAprobado', 'M')
            ->where('Semestre', 'NOT LIKE', '%-0')->distinct()->get();


        $cursosDesaprobadosTotal = Rendimiento::cursosDesaprobadosAlumno($alumno, config('settings')->semestre)->distinct()->get();

        $vecesDesaprobado = Rendimiento::cursosDesaprobadosAlumno($alumno, config('settings')->semestre)->where('Curricula', $alumno->Curricula)
            ->where('Escuela', $alumno->Escuela)->get();


        $cursosDesaprobados = Rendimiento::cursosDesaprobadosAlumno($alumno, config('settings')->semestre)->where('Curricula', $alumno->Curricula)
            ->where('Escuela', $alumno->Escuela)->distinct()->get();

        //dd($vecesDesaprobado->count());
        $cursos_curricula_anterior = collect(DB::connection('sqlsrv')->select('EXEC kw_analisis_academico_curricula_anterior ?', [$alumno->alumno]));
        $cursos_curricula_nueva = collect(DB::connection('sqlsrv')->select('EXEC kw_analisis_academico_curricula_nueva ?', [$alumno->alumno]));
        //dd($cursosDesaprobados);
        $cursos = collect(DB::connection('sqlsrv')->select('spIT_CAReporteCurricularIntegral ?,?,?', [$alumno->alumno, $alumno->Escuela, $alumno->Curricula]));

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

        $promedio = DB::connection('sqlsrv')->selectOne("SELECT dbo.kw_alumno_promedio_ponderado(?,?,?,?) AS promedio", [
            $alumno->getId(),$alumno->Escuela,$alumno->Curricula,$semestre->Semestre
        ]);

        $promedio = $promedio ? $promedio->promedio : 0;
        //   $alumno->update(['Curricula' => $curriculaActual]);

        return PDF::loadView('app.alumno.analisis_academico.show',
            compact('alumno', 'datos', 'cursos', 'cursos_curricula_anterior', 'cursos_curricula_nueva', 'cursos_desaprobados', 'promedio'))
            ->setPaper('a4')
            ->stream('Análisis Académico Integral - ' . $alumno->NombreCompleto . '.pdf');
    }

    public function notas(Alumno $alumno, Semestre $semestre, MatriculaRequest $request)
    {
        if(user()->esConsultas()){
            abort(403);
        }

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

    public function  boletaNotas(Alumno $alumno, Semestre $semestre, MatriculaRequest $request)
    {
        if(user()->esConsultas()){
            abort(403);
        }

        $detalle = $this->boletaDeNotasDetalle('01', $alumno->Escuela, $semestre->Semestre, $alumno->getId());
        return PDF::loadView('pages.alumno.boleta_notas.show', compact('detalle', 'alumno', 'semestre'))->stream('Boleta de notas - ' . $alumno->id . ' - ' . $semestre->Semestre . '.pdf');
    }

    public function consolidado_notas(Alumno $alumno, Semestre $semestre, MatriculaRequest $request)
    {

        if(user()->esConsultas()){
            abort(403);
        }
        $tipo = !$request->has('tipo') ? 'historico' : $request->get('tipo');

        $table = "";
        $cursos = DB::connection('sqlsrv')->select('spIT_CAreporteintegralzetnewzet ?,?,?,?,?,?,?,?', array($alumno->getId(), $alumno->Escuela, $alumno->Curricula, $semestre->Semestre, 'B', 'I', '', $tipo == 'historico' ? 'N' : 'S'));
        $totalCreditos = 0;
        $totalCreditosAprobados = 0;
        $totalCreditosSemestre = 0;
        $totalCreditosSemestreAprobados = 0;
        $totalSemestre = 0;
        $totalPromedio = 0;
        $contador = 0;
        $semestre_index = '';
        if (!is_null($cursos)) {
            foreach ($cursos as $key => $curso) {
                $contador++;
                $totalPromedio += $curso->numerocreditos * $curso->promedio;
                $totalCreditos += $curso->numerocreditos;
                if ($curso->promedio >= 11) {
                    $totalCreditosAprobados += $curso->numerocreditos;
                }
                if ($contador == 1) {
                    $semestre_index = $curso->semestre;
                    $table .= "<tr style='page-break-inside: avoid'><td colspan='6'>" . $curso->semestre . ", Escuela: " . utf8_encode($curso->nombreescuela) . "</td></tr>";
                }
                if ($contador >= 2 and $semestre_index != $curso->semestre) {
                    $semestre_index = $curso->semestre;
                    //crearmos el pie de la tabla
                    $table .= "<tr class='border-top-bottom'>";
                    $table .= "<td colspan='6'>
                                        <b>Total Cred: $totalCreditosSemestre</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <b>Total Cred. Aprob: $totalCreditosSemestreAprobados</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <b>Promedio Aprob: " . ($totalCreditosSemestre == 0 ? 0 : round($totalSemestre / $totalCreditosSemestre, 2)) . "</b>
                                    </td>";
                    $table .= "</tr>";
                    $table .= "<tr style='page-break-inside: avoid'><td colspan='6'>" . $curso->semestre . ", Escuela: " . utf8_encode($curso->nombreescuela) . "</td></tr>";

                    $totalSemestre = $curso->numerocreditos * $curso->promedio;
                    $totalCreditosSemestre = $curso->numerocreditos;
                    $totalCreditosSemestreAprobados = 0;
                    if ($curso->promedio >= 11) {
                        $totalCreditosSemestreAprobados = $curso->numerocreditos;
                    }
                } else {
                    $totalCreditosSemestre += $curso->numerocreditos;
                    $totalSemestre += $curso->numerocreditos * $curso->promedio;
                    if ($curso->promedio >= 11) {
                        $totalCreditosSemestreAprobados += $curso->numerocreditos;
                    }
                }
                $table .= "<tr style='page-break-inside: avoid'>";
                $table .= "<td></td>";
                $table .= "<td>$curso->curriculax &nbsp; $curso->codigo</td>";
                $table .= "<td class='centerText'>$curso->tipocurso</td>";
                $table .= "<td>" . utf8_encode($curso->nombre) . "</td>";
                $table .= "<td class='centerText'>$curso->numerocreditos</td>";
                $table .= "<td class='centerText'>$curso->promedio</td>";
                $table .= "</tr>";
            }
        }
        //esta parte es para sacer el pie de table del ultimo semestre
        $table .= "<tr class='border-top-bottom'>";
        $table .= "<td colspan='6'>
                            <b>Total Cred: $totalCreditosSemestre</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <b>Total Cred. Aprob: $totalCreditosSemestreAprobados</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <b>Promedio Aprob: " . ($totalCreditosSemestre == 0 ? 0 : round($totalSemestre / $totalCreditosSemestre, 2)) . "</b>
                        </td>";
        $table .= "</tr>";
        //los totales
        $table .= "<tr style='page-break-inside: avoid'>
                            <td colspan='3'><b>Total de Créditos: </b></td>
                            <td colspan='3'><b>$totalCreditos</b></td>
                        </tr>";
        $table .= "<tr style='page-break-inside: avoid'>
                    <td colspan='3'><b>Total de Créditos Aprobados: </b></td>
                    <td colspan='3'><b>$totalCreditosAprobados</b></td>
                </tr>";
        $table .= "<tr style='page-break-inside: avoid'>
                    <td colspan='3'><b>Promedio Ponderado Acumulado: </b></td>
                    <td colspan='3'><b>" . ($totalCreditos == 0 ? 0 : round($totalPromedio / $totalCreditos, 2)) . "</b></td>
                </tr>";

        $tipo == 'aprobados' ? 'Aprobados' : 'Histórico';
        return PDF::loadView('pages.alumno.consolidado_notas.show', compact('table', 'alumno', 'semestre', 'tipo'))
            ->stream('Consolidado de Notas ' . ($tipo) . ' - ' . $alumno->getId() . '.pdf');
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

    private function boletaDeNotasDetalle($sede, $escuela, $semestre, $alumno)
    {
        if(user()->esConsultas()){
            abort(403);
        }
        $cursos = DB::connection('sqlsrv')->select("spIT_CAFichaMatriculaImpresion ?,?,?,?,?", array($sede, $escuela, $semestre, 'I', $alumno));
        $dni = '';
        $facultad = '';
        $cant = count($cursos);
        if (!is_null($cursos) and $cant > 0) {
            $dni = $cursos[0]->dni;
            $facultad = $cursos[0]->nombrefacultad;
        }

        $table = "<table style='width:100%' class='table table-bordered table-condensed'>
                <tr style='page-break-inside: avoid'>
                    <th style='width:10%'>Código</th>
                    <th style='width:6%'>Grupo</th>
                    <th>Nombre del Curso</th>
                    <th style='width:10%'>Créditos</th>
                    <th style='width:10%'>Promedio</th>
                </tr>";

        $totalCreditos = 0;
        $creditosAprobados = 0;
        $notas = 0;
        $total = 0;

        if ($cant > 0) {
            foreach ($cursos as $curso) {
                $totalCreditos += $curso->numerocreditos;
                $notas += $curso->promedio * $curso->numerocreditos;
                if ($curso->promedio >= 11)
                    $creditosAprobados += $curso->numerocreditos;

                $table .= "<tr style='page-break-inside: avoid'>";
                $table .= "<td>" . $curso->curricula . '&nbsp;' . $curso->curso . "</td>";
                $table .= "<td>" . $curso->seccion . "</td>";
                $table .= "<td style='text-align:left'>" . utf8_encode($curso->nombre) . "</td>";
                $table .= "<td>" . $curso->numerocreditos . "</td>";
                $table .= "<td>" . $curso->promedio . "</td>";
                $table .= "</tr>";
            }
        }
        $table .= "<tr class='bold'>";
        $table .= "<td colspan='2'></td>";
        $table .= "<td colspan='2' style='text-align: right'>Promedio Semestre: </td>";
        $table .= "<td colspan='2'>" . ($totalCreditos != 0 ? round($notas / $totalCreditos, 2) : 0) . "</td>";
        $table .= "</tr>";
        $table .= "<tr class='bold'>";
        $table .= "<td colspan='2'></td>";
        $table .= "<td colspan='2' style='text-align: right'>Créditos Aprobados: </td>";
        $table .= "<td colspan='2'>" . $creditosAprobados . "</td>";
        $table .= "</tr>";
        $table .= "<tr class='bold'>";
        $table .= "<td colspan='2'></td>";
        $table .= "<td colspan='2' style='text-align: right'>Total Créditos: </td>";
        $table .= "<td colspan='2'>" . $totalCreditos . "</td>";
        $table .= "</tr>";

        $table .= "</table>";


        return array('facultad' => $facultad, 'dni' => $dni, 'table' => $table);
    }
}
