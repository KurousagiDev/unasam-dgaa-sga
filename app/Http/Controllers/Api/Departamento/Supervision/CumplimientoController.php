<?php

namespace App\Http\Controllers\Api\Departamento\Supervision;

use App\ActividadSemestral;
use App\CursoProgramado;
use App\DepartamentoAcademico;
use App\Docente;
use App\Formula;
use App\Models\Sga\Departamento\NotificacionIncumplimiento;
use App\Semestre;
use App\Silabo;
use App\Trabajador;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class CumplimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * Mirror de ReporteDirectorDepartamentoController@formula
     *
     * @param DepartamentoAcademico $departamentoacademico
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index($departamento_academico, Request $request)
    {
        $departamento_academico = DepartamentoAcademico::findOrFail($departamento_academico);
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;

        $trabajadores = Trabajador::conCarga($semestre)->select('Trabajador.Trabajador', 'Trabajador.NombreCompleto')
            ->with([
                'notificaciones_incumplimiento' => function ($query) {
                    return $query->select('id', 'trabajador_id', 'semestre', 'motivo_notificacion', 'notificado');
                }
            ])
            ->where('DepartamentoAcademico', $departamento_academico->id)->distinct()->get();

        $trabajadores->map(function ($trabajador) use ($semestre) {
            $trabajador->NombreCompleto = encode($trabajador->NombreCompleto);
            $trabajador->legajo = $trabajador->docente($semestre)->select('id')->first();

            $trabajador->actividad_semestral = $trabajador->actividad_semestral($semestre)->select('id')->first();

            $trabajador->cursos = $trabajador->cursoprogramado($semestre)
                ->select('CursoProgramado.CursoProgramado', 'CursoProgramado.Escuela', 'CursoProgramado.Curricula', 'CursoProgramado.Curso', 'CursoProgramado.Seccion', 'CursoProgramado.Semestre')

                ->get();
            $trabajador->cursos->map(function ($curso) use ($trabajador, $semestre) {
                $formulas = Formula::whereIn('curso_programado_id', $trabajador->cursos->pluck('CursoProgramado')->toArray())->withCount('notas_ingresadas')->get();

                $silabo = Silabo::where([
                    'escuela_id' => $curso->Escuela,
                    'curricula' => $curso->Curricula,
                    'curso' => trim($curso->Curso),
                    'seccion' => $curso->Seccion,
                    'semestre' => $semestre
                ])->select('slug', 'id')->first();
                $silabo_competencias = $curso->silaboCompetencia;
                $curso->silabo = !!$silabo || !!$silabo_competencias;
                $curso->formula = $formulas->whereLoose('curso_programado_id', $curso->CursoProgramado)->first() ? true : false;
                $curso->nota = $formulas->first(function ($key, $value) {
                    return $value->notas_ingresadas_count > 0;
                }) ? true : false;
                // $curso->nota = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('modificado', 1)->where('variable_id', '0')->first() ? true : false;
                //    $curso->nota = !!$formula ? ($formula->notas_ingresadas_count != 0) : false;

                return $curso;
            });
            $trabajador->silabo = collect([
                'total' => $trabajador->cursoprogramado($semestre)->count(),
                'formulas' => $trabajador->cursos->filter(function ($curso) {
                    return $curso->formula == true;
                })->count(),
                'notas' => $trabajador->cursos->filter(function ($curso) {
                    return $curso->nota == true;
                })->count(),
                'silabos' => $trabajador->cursos->filter(function ($curso) {
                    return $curso->silabo == true;
                })->count()
            ]);
            return $trabajador;
        });

        return [
            'docentes' => $trabajadores,
            'semestre' => Semestre::findOrFail($semestre),
            'departamento' => $departamento_academico
        ];
    }

    public function indexNotas($departamento_academico, Request $request)
    {
        $departamento_academico = DepartamentoAcademico::findOrFail($departamento_academico);
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $docentes = Trabajador::conCarga($semestre)->select('Trabajador.Trabajador', 'Trabajador.Trabajador as codigo', 'Trabajador.NombreCompleto as nombre_completo')
            ->where('DepartamentoAcademico', $departamento_academico->id)->distinct()
            ->with([
                'cursoprogramado' => function ($q) use ($semestre) {
                    return $q->select(
                        'Escuela.Descripcion as nombre_escuela',
                        'Curso.Curso as codigo_curso',
                        'Curso.Nombre as nombre_curso',
                        'CursoProgramado.Seccion as seccion',
                        'CursoProgramado.TrabajadorTeoria',
                        'CursoProgramado.CursoProgramado'
                    )
                        ->join('Curso', function ($join) {
                            $join->on('CursoProgramado.Escuela', '=', 'Curso.Escuela');
                            $join->on('CursoProgramado.Curricula', '=', 'Curso.Curricula');
                            $join->on('CursoProgramado.Curso', '=', 'Curso.Curso');
                        })
                        ->join('Escuela', 'Escuela.Escuela', '=', 'CursoProgramado.Escuela')
                        ->where('CursoProgramado.Semestre', $semestre);
                },
                'cursoprogramado.formulas_ingresables' => function ($q) {
                    return $q->withCount('notas_ingresadas');
                }
            ])->get();

        $docentes->map(function ($docente) {
            $docente->cursoprogramado->map(function ($curso) {
                $curso->formulas_hasta_hoy = $curso->formulas_ingresables->where('es_en_el_futuro', false)->values();
                $curso->total_formulas = $curso->formulas_hasta_hoy->count();
                $curso->total_formulas_con_notas = $curso->formulas_hasta_hoy->filter(function ($q) {
                    return $q->notas_ingresadas_count > 0;
                })->count();
                $curso->porcentaje = round(100 * $curso->total_formulas_con_notas / max($curso->total_formulas, 1), 2);

                return $curso;
            });

            $docente->total_formulas = $docente->cursoprogramado->sum('total_formulas');
            $docente->total_formulas_con_notas = $docente->cursoprogramado->sum('total_formulas_con_notas');
            $docente->porcentaje = round(100 * $docente->total_formulas_con_notas / max($docente->total_formulas, 1), 2);
            return $docente;
        });

        return [
            'docentes' => $docentes,
            'semestre' => Semestre::findOrFail($semestre),
            'departamento' => $departamento_academico
        ];
    }


    public function indexExport($departamento_academico, Request $request)
    {
        $departamento_academico = DepartamentoAcademico::findOrFail($departamento_academico);
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $docentes = Trabajador::conCarga($semestre)->select('Trabajador.Trabajador', 'Trabajador.Trabajador as codigo', 'Trabajador.NombreCompleto as nombre_completo')
            /* ->where('DepartamentoAcademico', $departamento_academico->id)*/ ->distinct()
            ->with([
                'cursoprogramado' => function ($q) use ($semestre) {
                    return $q->select(
                        'Escuela.Descripcion as nombre_escuela',
                        'Curso.Curso as codigo_curso',
                        'Curso.Nombre as nombre_curso',
                        'CursoProgramado.Seccion as seccion',
                        'CursoProgramado.TrabajadorTeoria',
                        'CursoProgramado.CursoProgramado'
                    )
                        ->join('Curso', function ($join) {
                            $join->on('CursoProgramado.Escuela', '=', 'Curso.Escuela');
                            $join->on('CursoProgramado.Curricula', '=', 'Curso.Curricula');
                            $join->on('CursoProgramado.Curso', '=', 'Curso.Curso');
                        })
                        ->join('Escuela', 'Escuela.Escuela', '=', 'CursoProgramado.Escuela')
                        ->where('CursoProgramado.Semestre', $semestre);
                },
                'cursoprogramado.formulas_ingresables' => function ($q) {
                    return $q->withCount('notas_ingresadas');
                }
            ])->get();

        $docentes->map(function ($docente) {
            $docente->cursoprogramado->map(function ($curso) {
                $curso->formulas_hasta_hoy = $curso->formulas_ingresables/*->where('es_en_el_futuro', false)*/ ->values();
                $curso->total_formulas = $curso->formulas_hasta_hoy->count();
                $curso->total_formulas_con_notas = $curso->formulas_hasta_hoy->filter(function ($q) {
                    return $q->notas_ingresadas_count > 0;
                })->count();
                $curso->porcentaje = round(100 * $curso->total_formulas_con_notas / max($curso->total_formulas, 1), 2);

                return $curso;
            });

            $docente->total_formulas = $docente->cursoprogramado->sum('total_formulas');
            $docente->total_formulas_con_notas = $docente->cursoprogramado->sum('total_formulas_con_notas');
            $docente->porcentaje = round(100 * $docente->total_formulas_con_notas / max($docente->total_formulas, 1), 2);
            return $docente;
        });

        return [
            'docentes' => $docentes,
            'semestre' => Semestre::findOrFail($semestre),
            'departamento' => $departamento_academico
        ];
    }

    public function indexNotasTodo(Request $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $docentes = Trabajador::conCarga($semestre)
            ->select('Trabajador.Trabajador', 'Trabajador.Trabajador as codigo', 'Trabajador.NombreCompleto as nombre_completo', 'Trabajador.DepartamentoAcademico')
            ->distinct()
            ->with([
                'cursoprogramado' => function ($q) use ($semestre) {
                    return $q->select(
                        'Escuela.Descripcion as nombre_escuela',
                        'Curso.Curso as codigo_curso',
                        'Curso.Nombre as nombre_curso',
                        'CursoProgramado.Seccion as seccion',
                        'CursoProgramado.TrabajadorTeoria',
                        'CursoProgramado.CursoProgramado'
                    )
                        ->join('Curso', function ($join) {
                            $join->on('CursoProgramado.Escuela', '=', 'Curso.Escuela');
                            $join->on('CursoProgramado.Curricula', '=', 'Curso.Curricula');
                            $join->on('CursoProgramado.Curso', '=', 'Curso.Curso');
                        })
                        ->join('Escuela', 'Escuela.Escuela', '=', 'CursoProgramado.Escuela')
                        ->where('CursoProgramado.Semestre', $semestre);
                },
                'cursoprogramado.formulas_ingresables' => function ($q) {
                    return $q->withCount('notas_ingresadas');
                },
                'departamento'
            ])->orderBy('Trabajador.DepartamentoAcademico')->orderBy('Trabajador.NombreCompleto')->get();

        $docentes->map(function ($docente) {
            $docente->cursoprogramado->map(function ($curso) {
                $curso->formulas_hasta_hoy = $curso->formulas_ingresables->where('es_en_el_futuro', false)->values();
                $curso->total_formulas = $curso->formulas_hasta_hoy->count();
                $curso->total_formulas_con_notas = $curso->formulas_hasta_hoy->filter(function ($q) {
                    return $q->notas_ingresadas_count > 0;
                })->count();
                $curso->porcentaje = round(100 * $curso->total_formulas_con_notas / max($curso->total_formulas, 1), 2);

                return $curso;
            });

            $docente->total_formulas = $docente->cursoprogramado->sum('total_formulas');
            $docente->total_formulas_con_notas = $docente->cursoprogramado->sum('total_formulas_con_notas');
            $docente->porcentaje = round(100 * $docente->total_formulas_con_notas / max($docente->total_formulas, 1), 2);
            return $docente;
        });

        return [
            'docentes' => $docentes->values(),
            'semestre' => Semestre::findOrFail($semestre)
        ];
    }


    public function index2($departamento_academico, Request $request)
    {

        $departamento_academico = DepartamentoAcademico::findOrFail($departamento_academico);
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $time_start = microtime(true);
        $trabajadores = DB::connection('sqlsrv')->select('EXEC sga.kw_coordinador_indicadores_cumplimiento ?,?', [$departamento_academico->id, $semestre]);
        $trabajadores = $this->convierteConsultaAObjeto($trabajadores);
        $trabajadores_id = $trabajadores->pluck('codigo')->toArray();
        $legajos = Docente::whereIn('trabajador', $trabajadores_id)->where('semestre', $semestre)->get();
        $actividades = ActividadSemestral::whereIn('trabajador_id', $trabajadores_id)->where('semestre', $semestre)->get();

        $cursos_programados = Trabajador::conCarga($semestre)->select('Trabajador.Trabajador', 'CursoProgramado')->where('Trabajador.DepartamentoAcademico', $departamento_academico->id)->get();
        $cursos_programados = $cursos_programados->groupBy('Trabajador');
        $trabajadores->map(function ($trabajador) use ($semestre, $legajos, $actividades, $cursos_programados) {

            $cargas = $cursos_programados->get($trabajador->codigo)->pluck('CursoProgramado')->toArray();

            $trabajador->legajo = $legajos->whereLoose('trabajador', $trabajador->codigo)->first();
            $trabajador->actividad_semestral = $actividades->whereLoose('trabajador_id', $trabajador->codigo)->first();
            $trabajador->formulas = Formula::select('curso_programado_id')->distinct('curso_programado_id')->whereIn('curso_programado_id', $cargas)->where('variable_id', '0')->get()->count();
            $trabajador->notas = Formula::select('curso_programado_id')->distinct('curso_programado_id')->whereIn('curso_programado_id', $cargas)->where('modificado', 1)->get()->count();
            return $trabajador;
        });


        $time_end = microtime(true);

        //dividing with 60 will give the execution time in minutes otherwise seconds
        $execution_time = ($time_end - $time_start);
        //  dd($execution_time);
        //zz  dd(DB::connection('sqlsrv')->getQueryLog());
        return [
            'docentes' => $trabajadores,
            'semestre' => Semestre::findOrFail($semestre),
            'departamento' => $departamento_academico
        ];
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $notificacion = NotificacionIncumplimiento::create([
            'trabajador_id' => $request->get('docente')['Trabajador'],
            'semestre' => $request->get('semestre'),
            'motivo_notificacion' => $request->get('motivo'),
            'notificador_id' => user()->getId(),
            'notificador_type' => get_class(user()),
            'mensaje' => $request->get('mensaje'),
            'color' => $request->get('color'),
            'corregido' => 0,
            'url' => $request->get('url')
        ]);
        return $notificacion;
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
