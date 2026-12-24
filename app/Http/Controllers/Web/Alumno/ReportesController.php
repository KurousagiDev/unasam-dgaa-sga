<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\Aplazado;
use App\Curricula;
use App\Curso;
use App\CursoProgramado;
use App\Escuela;
use App\Formula;
use App\Services\Alumno\AvanceNotasCalculator;
use App\HorarioAlt;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Nota;
use App\Models\Asistencia\Clases;
use App\Models\Sga\CursoMultipleSemestre;
use App\Models\Sga\CursoMultipleSemestreGrupoDocente;
use App\Models\Sga\CursoMultipleSemestreSeccionDocente;
use App\Models\Sga\CursoMultipleSemestreSeccion;
use App\Models\Sga\Sesion;
use App\Resolucion;
use App\Rendimiento;
use App\Semestre;
use League\Flysystem\Exception;
use DB;
use PDF;

class ReportesController extends Controller
{


    public function index(Request $request, Alumno $alumno)
    {
        $semestre = $this->inicializarSemestre($request);
        $semestre = Semestre::findOrFail($semestre);

        $cursoIdsMatriculados = $this->obtenerCursoIdsMatriculados($alumno, $semestre->Semestre);
        $tieneCursosMultiplesSemestre = $this->tieneCursosMultiplesEnSemestre($semestre->Semestre, $cursoIdsMatriculados);
        $this->authorizeForUser(user(), 'ver_reportes', $alumno);
        return view('app.alumno.reportes.index', compact('alumno', 'semestre', 'tieneCursosMultiplesSemestre'));
    }

    public function catedraCompartida(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'ver_reportes_academicos', $alumno);

        $semestre = $this->inicializarSemestre($request);
        $semestre = Semestre::findOrFail($semestre);
        $data = $this->armarDataCatedraCompartidaAlumno($alumno, $semestre->Semestre);

        return view('app.alumno.reportes.catedra_compartida.show', compact('alumno', 'semestre') + $data);
    }

    public function catedraCompartidaPdf(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'ver_reportes_academicos', $alumno);

        $semestre = $this->inicializarSemestre($request);
        $semestre = Semestre::findOrFail($semestre);
        $data = $this->armarDataCatedraCompartidaAlumno($alumno, $semestre->Semestre);

        return PDF::loadView('app.alumno.reportes.catedra_compartida.print', compact('alumno', 'semestre') + $data)
            ->setPaper('B4', 'portrait')
            ->stream('Horario catedra compartida - ' . $alumno->getId() . ' - ' . $semestre->Semestre . '.pdf');
    }


    public function rci_antiguo(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'ver_reportes_generales', $alumno);
        
        $cursos = DB::connection('sqlsrv')->select('spIT_CAReporteCurricularIntegral ?,?,?', [$alumno->getId(), $alumno->Escuela, $alumno->Curricula]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        return PDF::loadView('app.alumno.reportes.rci_antiguo.show', compact('cursos', 'alumno'))->setOption('footer-center', 'P-[page]')->stream('RCI - ' . $alumno->getId() . '.pdf');
    }

    public function rci(Alumno $alumno, Request $request)
    {
        
        $this->authorizeForUser(user(), 'ver_reportes_generales', $alumno);
       
        $semestre = $this->inicializarSemestre($request);

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_rci ?', [$alumno->getId()]);
        $cursos = $this->convierteConsultaAObjeto($cursos);
        
        $datos = collect(DB::connection('sqlsrv')->select("EXEC sga.kw_alumno_promedio_semestre_anterior ?, ?", [
            $alumno->alumno, $semestre
        ]))->first();

        /** Agrupa por ciclo */
        $ciclos_group = $cursos->groupBy('ciclo.valor');
        $ciclos = collect([]);
        foreach ($ciclos_group as $ciclo_group) {
            $ciclos->push((object)['datos' => $ciclo_group->first()->ciclo, 'cursos' => $ciclo_group]);
        }

        return PDF::loadView('app.alumno.reportes.rci.show', compact('ciclos', 'alumno', 'datos'))->setOption('footer-center', 'P-[page]')->stream('RCI - ' . $alumno->getId() . '.pdf');
    }

    public function cursosFaltantes(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'ver_reportes_academicos', $alumno);

        $semestre = $this->inicializarSemestre($request);
        $cursos = DB::connection('sqlsrv')->select('spIT_CACursosFaltantesZet ?,?,?,?,?,?,?', [$alumno->getId(), $alumno->Escuela, $alumno->Curricula, $semestre, 'B', 'A', 'O']);

        return PDF::loadView('app.alumno.reportes.cursos_faltantes.show', compact('cursos', 'alumno', 'semestre'))->setOption('footer-center', 'P-[page]')->stream('Cursos Faltantes - ' . $alumno->getId() . '.pdf');
    }

    public function vecesLlevadas(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'ver_reportes_academicos', $alumno);

        $semestre = $this->inicializarSemestre($request);
        $cursos = DB::connection('sqlsrv')->select('kw_analisis_academico_curricula_nueva ?, ?', [$alumno->getId(), $semestre]);

        return PDF::loadView('app.alumno.reportes.veces_llevadas.show', compact('cursos', 'alumno', 'semestre'))->setOption('footer-center', 'P-[page]')->stream('Veces desaprobadas - ' . $alumno->getId() . '.pdf');
    }

    public function resumenPronabec(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'ver_reportes_academicos', $alumno);

        $semestre = $this->inicializarSemestre($request);
        $cursos = DB::connection('sqlsrv')->select('kw_analisis_academico_curricula_nueva ?, ?', [$alumno->getId(), $semestre]);

        $cursos_matriculados = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_show ?, ?', [$alumno->codigo, $semestre]);
        $cursos_matriculados = collect($this->convierteConsultaAObjeto($cursos_matriculados));
        
        $cursos_asistencia = DB::connection('sqlsrv')->select('EXEC asistencia.usako_asistencia_alumno ?,?', [$semestre, $alumno->getId()]);
        $cursos_asistencia = $this->convierteConsultaAObjeto($cursos_asistencia);

        $reserva = Resolucion::join('sga.alumno_resolucion', 'sga.resoluciones.id', '=', 'sga.alumno_resolucion.resolucion_id')
            ->where('sga.alumno_resolucion.alumno_id', $alumno->getId())
            ->where('sga.resoluciones.motivo', 'reserva')
            ->where('sga.resoluciones.semestre', $semestre)
            ->get();

        $retiro = Resolucion::join('sga.alumno_resolucion', 'sga.resoluciones.id', '=', 'sga.alumno_resolucion.resolucion_id')
            ->where('sga.alumno_resolucion.alumno_id', $alumno->getId())
            ->where('sga.resoluciones.motivo', 'retiro')
            ->where('sga.resoluciones.semestre', $semestre)
            ->get();


        $cursos_detalle_asistencia = $alumno->rendimientosSinCurricula($semestre)->get();

        $num_semana = Clases::select('clases.numero_semana')->join('asistencia.sesiones', 'clases.sesion_id', '=', 'sesiones.id')
            ->where('Semestre', $semestre)->groupBy('clases.numero_semana')->orderBy('clases.numero_semana')->get();

        foreach ($cursos_detalle_asistencia as $rendimiento) {
            $rendimiento->sesiones = collect(DB::connection('sqlsrv')->select("exec asistencia.usako_num_sesiones ?", [$rendimiento->Rendimiento]));
            $rendimiento->inasistencias = collect(DB::connection('sqlsrv')->select("exec asistencia.kw_inasistencia_por_estudiante_por_clase ?", [$rendimiento->Rendimiento]));
        }

        return PDF::loadView('app.alumno.reportes.resumen_pronabec.show', 
        compact('cursos_matriculados', 'cursos_asistencia', 'alumno', 'semestre', 'reserva', 'retiro', 'cursos_detalle_asistencia'))
            ->stream('Reporte de inasistencias - ' . $alumno->getId() . ' - ' . $semestre . '.pdf');
    }


    public function analisisAcademico(Alumno $alumno, Semestre $semestre, Request $request)
    {

        $this->authorizeForUser(user(), 'ver_reportes_academicos', $alumno);

        $matriculas = Rendimiento::select('Semestre')->where('Alumno', $alumno->alumno)->where('TipoAprobado', 'M')
            ->where('Semestre', 'NOT LIKE', '%-0')->distinct()->get();

        $cursosDesaprobadosTotal = Rendimiento::cursosDesaprobadosAlumno($alumno, config('settings')->semestre)->distinct()->get();

        $vecesDesaprobado = Rendimiento::cursosDesaprobadosAlumno($alumno, config('settings')->semestre)->where('Curricula', $alumno->Curricula)
            ->where('Escuela', $alumno->Escuela)->get();


        $cursosDesaprobados = Rendimiento::cursosDesaprobadosAlumno($alumno, config('settings')->semestre)->where('Curricula', $alumno->Curricula)
            ->where('Escuela', $alumno->Escuela)->distinct()->get();

        //dd($vecesDesaprobado->count());
        $cursos_curricula_anterior = collect(DB::connection('sqlsrv')->select('EXEC kw_analisis_academico_curricula_anterior ?', [$alumno->alumno]));
        $cursos_curricula_nueva = collect(DB::connection('sqlsrv')->select('EXEC kw_analisis_academico_curricula_nueva ?, ?', [$alumno->alumno, config('settings')->semestre]));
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

        $promedio = DB::connection('sqlsrv')->selectOne('SELECT dbo.kw_alumno_promedio_ponderado(?,?,?,?) AS promedio', [
            $alumno->getId(), $alumno->Escuela, $alumno->Curricula, $semestre->Semestre
        ]);

        $promedio = $promedio ? $promedio->promedio : 0;

        return PDF::loadView(
            'app.alumno.reportes.analisis_academico.show',
            compact('alumno', 'datos', 'cursos', 'cursos_curricula_anterior', 'cursos_curricula_nueva', 'cursos_desaprobados', 'promedio')
        )
            ->setPaper('a4')->stream('Análisis Académico Integral - ' . $alumno->NombreCompleto . '.pdf');
    }

    public function notas(Alumno $alumno, Semestre $semestre, MatriculaRequest $request)
    {
        $this->authorizeForUser(user(), 'ver_reportes_academicos', $alumno);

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
            $curso->sustitutorio = Aplazado::where('alumno', $alumno->getId())->where('curso_programado_id', $curso->CursoProgramado)->first();
            return $curso;
        });

        $formulas = Formula::whereIn('curso_programado_id', $cursos_programados)->where('tipo', '1')->get();
        $notas = Nota::whereIn('formula_id', $formulas->pluck('id'))->where('alumno', $alumno->getId())->get();

        $formulas->map(function ($formula) use ($notas, $alumno) {
            $nota_bd = $notas->whereLoose('alumno', $alumno->getId())->whereLoose('formula_id', $formula->id)->first();
            $formula->valor = $nota_bd ? $nota_bd->valor : 21;
            $formula->nota = $formula->valor * $formula->peso;
        });

        return PDF::loadView('pages.alumno.notas.show2', compact('notas', 'semestre', 'alumno', 'cursos', 'formulas'))
            ->setPaper('a4')
            ->stream('Boleta de notas - ' . $alumno->getId());
    }

    public function boleta_notas(Alumno $alumno, Semestre $semestre, Request $request)
    {
        $this->authorizeForUser(user(), 'ver_reportes_academicos', $alumno);

        $detalle = $this->boletaDeNotasDetalle('01', $alumno->Escuela, $semestre->Semestre, $alumno->getId());
        $pdf = PDF::loadView('app.alumno.reportes.boleta_notas.show', compact('detalle', 'alumno', 'semestre'))
            ->setPaper('a4');

        return  $pdf->stream('Boleta de notas - ' . $alumno->getId() . ' - ' . $semestre->Semestre . '.pdf');
    }

    public function avance_notas(Alumno $alumno, Semestre $semestre, Request $request)
    {
        $this->authorizeForUser(user(), 'ver_reportes_academicos', $alumno);

        return view('app.alumno.reportes.avance_notas.show', $this->armarAvanceNotas($alumno, $semestre));
    }

    public function avance_notas_pdf(Alumno $alumno, Semestre $semestre, Request $request)
    {
        $this->authorizeForUser(user(), 'ver_reportes_academicos', $alumno);

        return PDF::loadView('app.alumno.reportes.avance_notas.print', $this->armarAvanceNotas($alumno, $semestre))
            ->setPaper('a4')
            ->stream('Avance de notas - ' . $alumno->getId() . '.pdf');
    }

    public function consolidado_notas(Alumno $alumno, Semestre $semestre, Request $request)
    {

        $this->authorizeForUser(user(), 'ver_reportes_academicos', $alumno);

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
                    $table .= "<tr style='page-break-inside: avoid'><td colspan='6'>" . $curso->semestre . ", Escuela: " . encode($curso->escuelita) . "</td></tr>";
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
                    $table .= "<tr style='page-break-inside: avoid'><td colspan='6'>" . $curso->semestre . ", Escuela: " . encode($curso->escuelita) . "</td></tr>";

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
                $table .= "<td>" . encode($curso->nombre) . "</td>";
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
        return PDF::loadView('app.alumno.reportes.consolidado_notas.show', compact('table', 'alumno', 'semestre', 'tipo'))
            ->stream('Consolidado de Notas ' . ($tipo) . ' - ' . $alumno->getId() . '.pdf');
    }

    public function plan_curricular(Alumno $alumno, Request $request)
    {

        $this->authorizeForUser(user(), 'ver_reportes_generales', $alumno);

        $escuela = $this->asignarVariable('escuela', $alumno->Escuela, $request);
        $curriculas = Curricula::where(DB::raw('CAST(Escuela AS INT)'), $escuela)->orderBy('Curricula', 'desc')->get();
        $curriculas_no_activas = $curriculas->filter(function ($q) use ($alumno, $escuela) {
            return ((int)$alumno->Escuela !== (int)$escuela ? true : $q->Curricula != $alumno->Curricula);
        })->sortByDesc('Curricula');
        $escuelas = Escuela::orderBy('nombre')->where('activo', true)->get();
        return view('app.alumno.reportes.plan_curricular.index', compact('alumno', 'curriculas', 'curriculas_no_activas', 'escuelas', 'escuela'));
    }


    /** Methods */

    public function getNotas($alumno, $variables, $notas_bd, $curso = '')
    {
        $notas = [];
        $nota = [];
        $nota['alumno'] = $alumno->getId();
        $nota['nombre_alumno'] = $alumno->NombreCompleto;
        $nota['variables'] = [];
        if ($curso) {
            $aplazado = Aplazado::where('alumno', $alumno->getId())->where('curso_programado_id', $curso->CursoProgramado)->first();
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
        if (user()->esConsultas()) {
          //  abort(403);
        }
        $cursos = $this->consultarCursosBoleta($escuela, $semestre, $alumno);
        $dni = '';
        $facultad = '';
        $cant = count($cursos);
        if ($cant > 0) {
            $dni = $cursos[0]->dni;
            $facultad = $cursos[0]->nombrefacultad;
        }

        $totalCreditos = 0;
        $creditosAprobados = 0;
        $notas = 0;

        if ($cant > 0) {
            foreach ($cursos as $curso) {
                $totalCreditos += $curso->numerocreditos;
                $notas += $curso->promedio * $curso->numerocreditos;
                if ($curso->promedio >= 11) {
                    $creditosAprobados += $curso->numerocreditos;
                }
            }
        }

        return array(
            'facultad' => $facultad,
            'dni' => $dni,
            'cursos' => $cursos ? $cursos : [],
            'promedio_semestre' => $totalCreditos != 0 ? round($notas / $totalCreditos, 2) : 0,
            'creditos_aprobados' => $creditosAprobados,
            'total_creditos' => $totalCreditos,
        );
    }

    /**
     * Cursos matriculados del alumno en el semestre, con datos de boleta.
     * Equivale a spIT_CAFichaMatriculaImpresion con tipo I.
     *
     * @param string $escuela
     * @param string $semestre
     * @param string $alumno
     * @return array
     */
    private function consultarCursosBoleta($escuela, $semestre, $alumno)
    {
        $filas = DB::connection('sqlsrv')
            ->table('Rendimiento as r')
            ->join('Alumno as a', 'r.Alumno', '=', 'a.Alumno')
            ->join('Curso as c', function ($join) {
                $join->on('r.Escuela', '=', 'c.Escuela')
                    ->on('r.Curricula', '=', 'c.Curricula')
                    ->on('r.Curso', '=', 'c.Curso');
            })
            ->join('Ciclo as ci', 'c.Ciclo', '=', 'ci.Ciclo')
            ->join('Escuela as e', 'e.Escuela', '=', 'r.Escuela')
            ->join('Facultad as f', 'f.Facultad', '=', 'e.Facultad')
            ->leftJoin('CursoProgramado as cp', function ($join) {
                $join->on('cp.Escuela', '=', 'r.Escuela')
                    ->on('cp.Curricula', '=', 'r.Curricula')
                    ->on('cp.Curso', '=', 'r.Curso')
                    ->on('cp.Semestre', '=', 'r.Semestre')
                    ->on('cp.Seccion', '=', 'r.Seccion');
            })
            ->leftJoin('Trabajador as tt', 'tt.Trabajador', '=', 'cp.TrabajadorTeoria')
            ->leftJoin('Trabajador as tc', 'tc.Trabajador', '=', 'cp.Trabajador')
            ->where('r.Escuela', $escuela)
            ->where('r.TipoAprobado', 'M')
            ->where('r.Semestre', $semestre)
            ->where('r.Alumno', $alumno)
            ->orderBy('a.NombreCompleto')
            ->orderBy('ci.Numero')
            ->orderBy('c.Mascara')
            ->select(
                'r.Alumno as alumno',
                'a.NombreCompleto as nombrecompleto',
                'a.Dni as dni',
                'c.Curso as curso',
                'r.Curricula as curricula',
                'c.Nombre as nombre',
                'c.NumeroCreditos as numerocreditos',
                'ci.Numero as ciclo',
                'c.Mascara as correlativo',
                'r.Seccion as seccion',
                'r.Grupo as grupo',
                'r.Semestre as semestre',
                'r.Promedio as promedio',
                'r.Escuela as escuela',
                'e.Descripcion as nombreescuela',
                'f.Descripcion as nombrefacultad',
                'cp.Nombredocente as nombredocente',
                'tt.NombreCompleto as nombreteoria',
                'tc.NombreCompleto as nombrecarga'
            )
            ->get();

        $cursos = [];
        foreach ($filas as $fila) {
            $nombreDocente = trim((string) $fila->nombredocente);
            if ($nombreDocente === '') {
                $nombreDocente = trim((string) $fila->nombreteoria);
            }
            if ($nombreDocente === '') {
                $nombreDocente = trim((string) $fila->nombrecarga);
            }
            $fila->docente = $nombreDocente !== '' ? $nombreDocente : '—';
            $cursos[] = $fila;
        }

        return $cursos;
    }

    /**
     * Cursos, fórmulas y tablero del avance de notas.
     *
     * @param \App\Alumno $alumno
     * @param \App\Semestre $semestre
     * @return array
     */
    private function armarAvanceNotas(Alumno $alumno, Semestre $semestre)
    {
        $cursos_matriculados = Rendimiento::cursosProgramados($alumno, $semestre)
            ->select(
                'Rendimiento.Alumno',
                'CursoProgramado.CursoProgramado',
                'CursoProgramado.TrabajadorTeoria',
                'CursoProgramado.Nombredocente',
                'Rendimiento.Escuela',
                'Rendimiento.Curricula',
                'Rendimiento.Curso',
                'Rendimiento.Seccion',
                'Rendimiento.Grupo',
                'Rendimiento.Encuesta'
            )
            ->distinct()->get();

        $cursos = $this->obtenFormulas($cursos_matriculados, $semestre)
            ->sortBy(function ($curso) {
                return trim((string) $curso->Curso);
            })
            ->values();
        $tablero = $this->armarTableroAvance($cursos, $semestre);
        $datos = compact('semestre', 'alumno', 'cursos', 'tablero');
        $this->redondearNotaFinalAvance($datos);

        return $datos;
    }

    /**
     * Totales y filas para el tablero gráfico del avance de notas.
     *
     * @param \Illuminate\Support\Collection $cursos
     * @param \App\Semestre $semestre
     * @return array
     */
    private function armarTableroAvance($cursos, $semestre)
    {
        $filas = [];
        $creditosAvance = 0;
        $sumaAvance = 0;
        $sumaAvanceRedondeado = 0;
        $creditosCierre = 0;
        $sumaCierre = 0;
        $sumaCierreRedondeado = 0;
        $evaluacionesIngresadas = 0;
        $evaluacionesTotal = 0;
        $cursosConAvance = 0;
        $cursosAprobatorios = 0;
        $cursosEnCurso = 0;
        $cursosCompletos = 0;

        foreach ($cursos as $curso) {
            $visible = $curso->Encuesta || $semestre->Semestre != config('settings.semestre') || guard() == 'admin';
            $avance = $curso->avance;
            $creditos = $curso->datoscurso ? (int) $curso->datoscurso->NumeroCreditos : 0;
            $nombre = $curso->datoscurso ? $curso->datoscurso->Nombre : $curso->Curso;
            $fila = [
                'codigo' => $curso->Curso,
                'nombre' => $nombre,
                'etiqueta' => trim($curso->Curso),
                'creditos' => $creditos,
                'avance' => null,
                'cierre' => null,
                'pct_ingresadas' => null,
                'ingresadas' => 0,
                'total_hojas' => 0,
                'visible' => false,
                'estado' => 'Sin fórmula',
            ];

            if (!$curso->formulas || $curso->formulas->isEmpty() || !$avance) {
                $filas[] = $fila;
                continue;
            }

            if (!$visible) {
                $fila['estado'] = 'Encuesta pendiente';
                $filas[] = $fila;
                continue;
            }

            $ingresadas = max(0, (int) $avance['total_hojas'] - (int) $avance['pendientes']);
            $totalHojas = (int) $avance['total_hojas'];
            $fila['visible'] = true;
            $fila['avance'] = isset($avance['promedio_avance_redondeado'])
                ? $avance['promedio_avance_redondeado']
                : $avance['promedio_avance'];
            $fila['cierre'] = isset($avance['promedio_cierre_redondeado'])
                ? $avance['promedio_cierre_redondeado']
                : $avance['promedio_cierre'];
            $fila['ingresadas'] = $ingresadas;
            $fila['total_hojas'] = $totalHojas;
            $fila['pct_ingresadas'] = $totalHojas > 0 ? round($ingresadas * 100 / $totalHojas, 1) : 0;
            $fila['estado'] = $avance['pendientes'] > 0 ? 'En curso' : 'Completo';

            $evaluacionesIngresadas += $ingresadas;
            $evaluacionesTotal += $totalHojas;

            if ($avance['promedio_avance'] !== null && $creditos > 0) {
                $sumaAvance += $avance['promedio_avance'] * $creditos;
                $creditosAvance += $creditos;
                $cursosConAvance++;
            }
            if ($fila['avance'] !== null && $creditos > 0) {
                $sumaAvanceRedondeado += $fila['avance'] * $creditos;
                if ($fila['avance'] >= 11) {
                    $cursosAprobatorios++;
                }
            }
            if ($avance['promedio_cierre'] !== null && $creditos > 0) {
                $sumaCierre += $avance['promedio_cierre'] * $creditos;
                $creditosCierre += $creditos;
            }
            if ($fila['cierre'] !== null && $creditos > 0) {
                $sumaCierreRedondeado += $fila['cierre'] * $creditos;
            }
            if ($avance['pendientes'] > 0) {
                $cursosEnCurso++;
            } else {
                $cursosCompletos++;
            }

            $filas[] = $fila;
        }

        return [
            'filas' => $filas,
            'promedio_avance' => $creditosAvance > 0 ? round($sumaAvance / $creditosAvance, 2) : null,
            'promedio_cierre' => $creditosCierre > 0 ? round($sumaCierre / $creditosCierre, 2) : null,
            'promedio_avance_redondeado' => $creditosAvance > 0 ? round($sumaAvanceRedondeado / $creditosAvance, 2) : null,
            'promedio_cierre_redondeado' => $creditosCierre > 0 ? round($sumaCierreRedondeado / $creditosCierre, 2) : null,
            'evaluaciones_ingresadas' => $evaluacionesIngresadas,
            'evaluaciones_total' => $evaluacionesTotal,
            'pct_evaluaciones' => $evaluacionesTotal > 0 ? round($evaluacionesIngresadas * 100 / $evaluacionesTotal, 1) : null,
            'cursos_con_avance' => $cursosConAvance,
            'cursos_aprobatorios' => $cursosAprobatorios,
            'cursos_en_curso' => $cursosEnCurso,
            'cursos_completos' => $cursosCompletos,
        ];
    }

    /**
     * Conserva la nota calculada y agrega la versión redondeada a entero.
     * 10.5 pasa a 11. Los gráficos usan solo el redondeado.
     *
     * @param array $datos
     * @return void
     */
    private function redondearNotaFinalAvance(array &$datos)
    {
        foreach ($datos['cursos'] as $curso) {
            if (!$curso->avance) {
                continue;
            }

            $avance = $curso->avance;
            foreach (['promedio_avance', 'promedio_cierre', 'promedio_sustituido'] as $campo) {
                $avance[$campo . '_redondeado'] = $avance[$campo] !== null ? round($avance[$campo]) : null;
            }

            $avance['promedio_final_calculado'] = null;
            if ($avance['promedio_final'] !== null) {
                $baseFinal = $avance['promedio_sustituido'] !== null
                    ? $avance['promedio_sustituido']
                    : $avance['promedio_cierre'];
                if ($avance['aplazado_nota'] !== null && $baseFinal !== null
                    && $baseFinal >= AvanceNotasCalculator::NOTA_MINIMA_APLAZADO) {
                    $avance['promedio_final_calculado'] = $avance['aplazado_nota'];
                } else {
                    $avance['promedio_final_calculado'] = $baseFinal;
                }
                $avance['promedio_final'] = $avance['promedio_final_calculado'] !== null
                    ? round($avance['promedio_final_calculado'])
                    : round($avance['promedio_final']);
                $avance['aprobado'] = $avance['promedio_final'] >= AvanceNotasCalculator::NOTA_APROBATORIA;
            }

            $curso->avance = $avance;
        }

        $datos['tablero'] = $this->armarTableroAvance($datos['cursos'], $datos['semestre']);
    }

    private function obtenFormulas($cursos_matriculados, $semestre)
    {
        $calculator = new AvanceNotasCalculator();
        $permiteAplazado = substr($semestre->Semestre, 4, 2) != '-0';

        foreach ($cursos_matriculados as $curso) {
            $curso->datoscurso = Curso::where('Curso', $curso->Curso)
                ->where('Escuela', $curso->Escuela)
                ->where('Curricula', $curso->Curricula)
                ->first();

            $curso->formulas = Formula::where('curso_programado_id', $curso->CursoProgramado)
                ->where('variable_id', 0)
                ->orderBy('id')
                ->with(['detalles' => function ($query) {
                    $query->orderBy('id');
                }, 'detalles.notaAlumno' => function ($query) use ($curso) {
                    return $query->where('alumno', $curso->Alumno);
                }, 'notaAlumno' => function ($query) use ($curso) {
                    return $query->where('alumno', $curso->Alumno);
                }])->get();

            $curso->sustitutorio = Aplazado::where('alumno', $curso->Alumno)
                ->where('curso_programado_id', $curso->CursoProgramado)
                ->first();

            $curso->avance = null;
            if (!$curso->formulas->isEmpty()) {
                $curso->avance = $calculator->calcular(
                    $this->formulasParaCalculo($curso->formulas),
                    $this->sustitutorioParaCalculo($curso->sustitutorio),
                    $permiteAplazado
                );
            }
        }
        return $cursos_matriculados;
    }

    /**
     * @param \Illuminate\Support\Collection $formulas
     * @return array
     */
    private function formulasParaCalculo($formulas)
    {
        $criterios = [];
        foreach ($formulas as $formula) {
            $detalles = [];
            foreach ($formula->detalles as $detalle) {
                $detalles[] = [
                    'id' => $detalle->id,
                    'variable' => $detalle->variable,
                    'descripcion' => $detalle->descripcion,
                    'peso' => $detalle->peso,
                    'nota' => $detalle->notaAlumno ? $detalle->notaAlumno->valor : null,
                    'nota_id' => $detalle->notaAlumno ? $detalle->notaAlumno->id : null,
                ];
            }
            $criterios[] = [
                'id' => $formula->id,
                'variable' => $formula->variable,
                'descripcion' => $formula->descripcion,
                'peso' => $formula->peso,
                'nota' => $formula->notaAlumno ? $formula->notaAlumno->valor : null,
                'nota_id' => $formula->notaAlumno ? $formula->notaAlumno->id : null,
                'detalles' => $detalles,
            ];
        }
        return $criterios;
    }

    /**
     * @param \App\Aplazado|null $sustitutorio
     * @return array|null
     */
    private function sustitutorioParaCalculo($sustitutorio)
    {
        if (!$sustitutorio) {
            return null;
        }
        return [
            'formula_id' => $sustitutorio->formula_id,
            'nota_id' => $sustitutorio->nota_id,
            'variable' => $sustitutorio->variable,
            'sustitutorio' => $sustitutorio->sustitutorio,
            'aplazado' => $sustitutorio->aplazado,
        ];
    }

    private function armarDataCatedraCompartidaAlumno(Alumno $alumno, $semestre)
    {
        $rendimientosMatriculados = Rendimiento::where('Rendimiento.Alumno', $alumno->getId())
            ->join('Curso', function ($join) {
                $join->on('Curso.Escuela', '=', 'Rendimiento.Escuela');
                $join->on('Curso.Curricula', '=', 'Rendimiento.Curricula');
                $join->on('Curso.Curso', '=', 'Rendimiento.Curso');
            })
            ->where('Rendimiento.Semestre', $semestre)
            ->where('Rendimiento.TipoAprobado', 'M')
            ->select([
                'Curso.id as curso_id',
                'Rendimiento.Seccion as seccion_codigo',
                'Rendimiento.Grupo as grupo_codigo',
            ])
            ->get();

        $cursoIdsMatriculados = $rendimientosMatriculados->pluck('curso_id')->map(function ($id) {
            return (int) $id;
        })->unique()->values()->all();

        $cmsPorCurso = collect();
        if (!empty($cursoIdsMatriculados)) {
            $cmsPorCurso = CursoMultipleSemestre::where('semestre_id', $semestre)
                ->whereIn('curso_id', $cursoIdsMatriculados)
                ->with([
                    'curso',
                    'secciones' => function ($q) {
                        $q->orderBy('codigo');
                    },
                    'secciones.seccionDocentes.docente',
                    'secciones.grupos' => function ($q) {
                        $q->orderBy('codigo');
                    },
                    'secciones.grupos.grupoDocentes.docente',
                ])
                ->get();
        }

        $seccionDocenteIds = [];
        $grupoDocenteIds = [];
        $metaSeccionDocente = [];
        $metaGrupoDocente = [];
        $resumenCursosMap = [];
        foreach ($rendimientosMatriculados as $r) {
            $cms = $cmsPorCurso->where('curso_id', (int) $r->curso_id)->first();
            if (!$cms) {
                continue;
            }
            $cursoObj = $cms->curso;
            $cursoCodigo = $cursoObj ? (isset($cursoObj->Curso) ? $cursoObj->Curso : '—') : '—';
            $cursoNombre = $cursoObj ? (isset($cursoObj->Nombre) ? $cursoObj->Nombre : '—') : '—';
            $seccion = $cms->secciones->first(function ($index, $s) use ($r) {
                return (string) $s->codigo === (string) $r->seccion_codigo;
            });
            if (!$seccion) {
                continue;
            }
            $docentesTeoria = [];
            foreach ($seccion->seccionDocentes as $sd) {
                $seccionDocenteIds[] = (int) $sd->id;
                $d = $sd->docente;
                $docenteNombre = $d
                    ? (isset($d->NombreCompleto) ? $d->NombreCompleto : (isset($d->Nombre) ? $d->Nombre : '—'))
                    : '—';
                $docentesTeoria[] = $docenteNombre . ' (' . ((bool) $sd->es_principal ? 'Coordinador' : 'Asistente') . ')';
                $metaSeccionDocente[(int) $sd->id] = [
                    'curso_codigo' => $cursoCodigo,
                    'curso_nombre' => $cursoNombre,
                    'docente' => $docenteNombre,
                    'tipo' => 'T',
                ];
            }
            $keyTeoria = implode('|', [
                $cursoCodigo,
                (string) $seccion->codigo,
                '—',
                'T',
            ]);
            if (!isset($resumenCursosMap[$keyTeoria])) {
                $resumenCursosMap[$keyTeoria] = [
                    'curso_codigo' => $cursoCodigo,
                    'curso_nombre' => $cursoNombre,
                    'ciclo' => $cursoObj ? (isset($cursoObj->Ciclo) ? $cursoObj->Ciclo : '—') : '—',
                    'tipo' => 'Teoría',
                    'seccion' => $seccion->codigo,
                    'grupo' => '—',
                    'docentes' => $docentesTeoria,
                ];
            }

            $grupoCodigo = trim((string) (isset($r->grupo_codigo) ? $r->grupo_codigo : ''));
            $docentesGrupo = [];
            if ($grupoCodigo !== '') {
                $grupo = $seccion->grupos->first(function ($index, $g) use ($grupoCodigo) {
                    return (string) $g->codigo === (string) $grupoCodigo;
                });
                if (!$grupo) {
                    continue;
                }
                foreach ($grupo->grupoDocentes as $gd) {
                    $grupoDocenteIds[] = (int) $gd->id;
                    $d = $gd->docente;
                    $docenteNombre = $d
                        ? (isset($d->NombreCompleto) ? $d->NombreCompleto : (isset($d->Nombre) ? $d->Nombre : '—'))
                        : '—';
                    $docentesGrupo[] = $docenteNombre;
                    $metaGrupoDocente[(int) $gd->id] = [
                        'curso_codigo' => $cursoCodigo,
                        'curso_nombre' => $cursoNombre,
                        'docente' => $docenteNombre,
                        'tipo' => 'P',
                    ];
                }
                $keyPractica = implode('|', [
                    $cursoCodigo,
                    (string) $seccion->codigo,
                    (string) $grupo->codigo,
                    'P',
                ]);
                if (!isset($resumenCursosMap[$keyPractica])) {
                    $resumenCursosMap[$keyPractica] = [
                        'curso_codigo' => $cursoCodigo,
                        'curso_nombre' => $cursoNombre,
                        'ciclo' => $cursoObj ? (isset($cursoObj->Ciclo) ? $cursoObj->Ciclo : '—') : '—',
                        'tipo' => 'Práctica',
                        'seccion' => $seccion->codigo,
                        'grupo' => $grupo->codigo,
                        'docentes' => $docentesGrupo,
                    ];
                }
            }
        }
        $seccionDocenteIds = array_values(array_unique($seccionDocenteIds));
        $grupoDocenteIds = array_values(array_unique($grupoDocenteIds));

        $resumenCursos = collect(array_values($resumenCursosMap))
            ->sortBy(function ($item) {
                return str_pad((string) $item['ciclo'], 4, '0', STR_PAD_LEFT)
                    . '-' . $item['curso_codigo']
                    . '-' . ($item['tipo'] === 'Teoría' ? '0' : '1')
                    . '-' . str_pad((string) $item['seccion'], 4, '0', STR_PAD_LEFT)
                    . '-' . str_pad((string) ($item['grupo'] === '—' ? 0 : $item['grupo']), 4, '0', STR_PAD_LEFT);
            })
            ->values()
            ->all();

        $sesiones = collect();
        if (!empty($seccionDocenteIds) || !empty($grupoDocenteIds)) {
            $sesiones = Sesion::query()
                ->where(function ($q) use ($seccionDocenteIds, $grupoDocenteIds) {
                    if (!empty($seccionDocenteIds)) {
                        $q->orWhere(function ($q2) use ($seccionDocenteIds) {
                            $q2->where('fuente_type', CursoMultipleSemestreSeccionDocente::class)
                                ->whereIn('fuente_id', $seccionDocenteIds);
                        });
                    }
                    if (!empty($grupoDocenteIds)) {
                        $q->orWhere(function ($q2) use ($grupoDocenteIds) {
                            $q2->where('fuente_type', CursoMultipleSemestreGrupoDocente::class)
                                ->whereIn('fuente_id', $grupoDocenteIds);
                        });
                    }
                })
                ->orderBy('semana')
                ->orderBy('inicio')
                ->get();
        }

        $diasNombres = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
        $coloresPaleta = ['#d4edda', '#cce5ff', '#fff3cd', '#f8d7da', '#e2d5f1', '#d1ecf1', '#fce8d5'];
        $cursoColores = [];
        $cursoCodigos = [];
        foreach ($metaSeccionDocente as $meta) {
            if (!in_array($meta['curso_codigo'], $cursoCodigos)) {
                $cursoCodigos[] = $meta['curso_codigo'];
            }
        }
        foreach ($metaGrupoDocente as $meta) {
            if (!in_array($meta['curso_codigo'], $cursoCodigos)) {
                $cursoCodigos[] = $meta['curso_codigo'];
            }
        }
        foreach ($cursoCodigos as $idx => $codigo) {
            $cursoColores[$codigo] = isset($coloresPaleta[$idx]) ? $coloresPaleta[$idx] : $coloresPaleta[$idx % count($coloresPaleta)];
        }
        $bloquesHorario = HorarioAlt::query()
            ->select('Horario as id', 'HoraIni as hora_inicio', 'HoraFin as hora_fin')
            ->where('Dia', 'LU')
            ->where('programable', 1)
            ->orderBy('HoraIni')
            ->get();
        $bloquesHorario = $bloquesHorario->map(function ($h) {
            $ini = \Carbon\Carbon::parse($h->hora_inicio);
            $fin = \Carbon\Carbon::parse($h->hora_fin);
            return [
                'id' => (int) $h->id,
                'inicio_min' => ((int) $ini->format('G') * 60) + (int) $ini->format('i'),
                'fin_min' => ((int) $fin->format('G') * 60) + (int) $fin->format('i'),
                'rango' => $ini->format('H:i') . ' - ' . $fin->format('H:i'),
            ];
        })->values()->all();

        $horariosPorSemana = [];
        foreach ($sesiones as $s) {
            $inicio = \Carbon\Carbon::parse($s->inicio);
            $fin = \Carbon\Carbon::parse($s->fin);
            $dia = (int) $inicio->dayOfWeek - 1;
            if ($dia < 0) {
                $dia = 6;
            }
            if ($dia > 5) {
                continue;
            }
            $inicioMin = ((int) $inicio->format('G') * 60) + (int) $inicio->format('i');
            $finMin = ((int) $fin->format('G') * 60) + (int) $fin->format('i');
            $meta = null;
            if ($s->fuente_type === CursoMultipleSemestreSeccionDocente::class) {
                $meta = isset($metaSeccionDocente[(int) $s->fuente_id]) ? $metaSeccionDocente[(int) $s->fuente_id] : null;
            } elseif ($s->fuente_type === CursoMultipleSemestreGrupoDocente::class) {
                $meta = isset($metaGrupoDocente[(int) $s->fuente_id]) ? $metaGrupoDocente[(int) $s->fuente_id] : null;
            }
            $cursoCodigo = $meta ? $meta['curso_codigo'] : '—';
            $cursoNombre = $meta ? $meta['curso_nombre'] : '—';
            $docenteNombre = $meta ? $meta['docente'] : '—';
            $tipo = $meta ? $meta['tipo'] : ($s->fuente_type === CursoMultipleSemestreSeccionDocente::class ? 'T' : 'P');
            $color = isset($cursoColores[$cursoCodigo]) ? $cursoColores[$cursoCodigo] : '#f8f9fa';
            foreach ($bloquesHorario as $bloque) {
                if ($bloque['inicio_min'] >= $inicioMin && $bloque['fin_min'] <= $finMin) {
                    $horariosPorSemana[(int) $s->semana][] = [
                        'dia' => $dia,
                        'bloque_id' => $bloque['id'],
                        'rango' => $bloque['rango'],
                        'curso_codigo' => $cursoCodigo,
                        'curso_nombre' => $cursoNombre,
                        'docente' => $docenteNombre,
                        'ambiente' => $s->ambiente ?: '—',
                        'tipo' => $tipo,
                        'color' => $color,
                    ];
                }
            }
        }
        $semanasHorario = collect(array_keys($horariosPorSemana))->sort()->values()->all();
        foreach ($horariosPorSemana as $semana => $items) {
            usort($items, function ($a, $b) {
                if ($a['bloque_id'] === $b['bloque_id']) {
                    if ($a['dia'] == $b['dia']) {
                        return 0;
                    }
                    return ($a['dia'] < $b['dia']) ? -1 : 1;
                }
                if ($a['bloque_id'] == $b['bloque_id']) {
                    return 0;
                }
                return ($a['bloque_id'] < $b['bloque_id']) ? -1 : 1;
            });
            $horariosPorSemana[$semana] = $items;
        }

        return [
            'resumenCursos' => $resumenCursos,
            'semanasHorario' => $semanasHorario,
            'diasNombres' => $diasNombres,
            'bloquesHorario' => $bloquesHorario,
            'horariosPorSemana' => $horariosPorSemana,
            'cursoColores' => $cursoColores,
        ];
    }

    private function obtenerCursoIdsMatriculados(Alumno $alumno, $semestre)
    {
        return Rendimiento::where('Rendimiento.Alumno', $alumno->getId())
            ->join('Curso', function ($join) {
                $join->on('Curso.Escuela', '=', 'Rendimiento.Escuela');
                $join->on('Curso.Curricula', '=', 'Rendimiento.Curricula');
                $join->on('Curso.Curso', '=', 'Rendimiento.Curso');
            })
            ->where('Rendimiento.Semestre', $semestre)
            ->where('Rendimiento.TipoAprobado', 'M')
            ->distinct()
            ->pluck('Curso.id')
            ->map(function ($id) {
                return (int) $id;
            })
            ->values()
            ->all();
    }

    private function tieneCursosMultiplesEnSemestre($semestre, array $cursoIdsMatriculados)
    {
        return !empty($cursoIdsMatriculados) && CursoMultipleSemestreSeccion::query()
            ->whereHas('cursoMultipleSemestre', function ($q) use ($semestre, $cursoIdsMatriculados) {
                $q->where('semestre_id', $semestre)
                    ->whereIn('curso_id', $cursoIdsMatriculados);
            })
            ->exists();
    }
}
