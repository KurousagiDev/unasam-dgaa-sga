<?php

namespace App\Http\Controllers\Web\Escuela;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Escuela;
use App\Models\Horario\Curso;
use App\Models\Maestros\AmbienteSemestre;
use App\Traits\AsignaVariables;
use App\Http\Requests\EscuelaRequest as Request;
use DB;
use App\Models\Horario\AmbienteCurso;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Services\Horario\GeneradorCspSimulacionService;
use App\Services\Horario\GeneradorMlSimulacionService;
use App\Services\Horario\GeneradorPlantillaSimulacionService;
use App\Services\Horario\GeneradorSqlSimulacionService;

class GeneradorHorariosController extends Controller
{
    use AsignaVariables;

    /**
     * Hub de métodos de generación digital de horarios.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            if ($escuela->horario()) {
                if ($escuela->horario()->validado) {
                    abort(403, 'Usted ya validó sus horarios');
                }
            }
        }

        return view('app.escuela.horario.generador.index', compact('escuela'));
    }

    /**
     * Generación de horarios por método SQL (procedimientos almacenados).
     *
     * @return \Illuminate\Http\Response
     */
    public function sql(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            if ($escuela->horario()) {
                if ($escuela->horario()->validado) {
                    abort(403, 'Usted ya validó sus horarios');
                }
            }
        }

        $handle = DB::connection('sqlsrv')->getPdo();
        $handle->exec('SET QUOTED_IDENTIFIER ON');
        $handle->exec('SET ANSI_WARNINGS ON');
        $handle->exec('SET ANSI_PADDING ON');
        $handle->exec('SET ANSI_NULLS ON');
        $handle->exec('SET CONCAT_NULL_YIELDS_NULL ON');

        $semestre = $this->inicializarSemestre($request);
        $cursos = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_escuela_obtener_cursos_programados_con_restricciones ?,?', [
            $escuela->escuela_id, $semestre
        ]));
        $cursos->map(function ($curso) {
            $curso->curso = encode($curso->curso);
            $curso->estado = $curso->programar == 0 ? false : true;
            $curso->enforzar_ambiente = $curso->enforzar_ambiente == 1 ? true : false;
            $curso->enforzar_horario = $curso->enforzar_horario == 1 ? true : false;
            return $curso;
        });

        // Unir filas T y P del mismo curso en un solo registro T-P (datos del de teoría).
        $cursos = $cursos
            ->groupBy(function ($curso) {
                return implode('|', [
                    $curso->curso_id ?? '',
                    $curso->curricula ?? '',
                    $curso->ciclo ?? '',
                    $curso->seccion ?? '',
                    $curso->grupo ?? '',
                ]);
            })
            ->map(function ($grupo) {
                $teoria = $grupo->where('tipo_hora', 'T')->first();
                $practica = $grupo->where('tipo_hora', 'P')->first();

                if ($teoria && $practica) {
                    $teoria->tipo_hora = 'T-P';
                    return collect([$teoria]);
                }

                return $grupo->values();
            })
            ->flatten(1)
            ->values();

        return view('app.escuela.horario.generador.sql', compact('cursos', 'escuela'));
    }

    /**
     * Mock demostrativo del método SQL (no escribe horarios reales).
     *
     * @return \Illuminate\Http\Response
     */
    public function sqlMock(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            if ($escuela->horario()) {
                if ($escuela->horario()->validado) {
                    abort(403, 'Usted ya validó sus horarios');
                }
            }
        }

        $semestre = $this->inicializarSemestre($request);
        $cursos = collect();

        try {
            $handle = DB::connection('sqlsrv')->getPdo();
            $handle->exec('SET QUOTED_IDENTIFIER ON');
            $handle->exec('SET ANSI_WARNINGS ON');
            $handle->exec('SET ANSI_PADDING ON');
            $handle->exec('SET ANSI_NULLS ON');
            $handle->exec('SET CONCAT_NULL_YIELDS_NULL ON');

            $cursos = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_escuela_obtener_cursos_programados_con_restricciones ?,?', [
                $escuela->escuela_id, $semestre
            ]));
            $cursos->map(function ($curso) {
                $curso->curso = encode($curso->curso);
                $curso->estado = false;
                $curso->error = null;
                $curso->procesando = false;
                $curso->enforzar_ambiente = $curso->enforzar_ambiente == 1 ? true : false;
                $curso->enforzar_horario = $curso->enforzar_horario == 1 ? true : false;
                return $curso;
            });

            $cursos = $cursos
                ->groupBy(function ($curso) {
                    return implode('|', [
                        $curso->curso_id ?? '',
                        $curso->curricula ?? '',
                        $curso->ciclo ?? '',
                        $curso->seccion ?? '',
                        $curso->grupo ?? '',
                    ]);
                })
                ->map(function ($grupo) {
                    $teoria = $grupo->where('tipo_hora', 'T')->first();
                    $practica = $grupo->where('tipo_hora', 'P')->first();

                    if ($teoria && $practica) {
                        $teoria->tipo_hora = 'T-P';
                        return collect([$teoria]);
                    }

                    return $grupo->values();
                })
                ->flatten(1)
                ->values();
        } catch (\Exception $e) {
            $cursos = collect();
        }

        $simulacion = new GeneradorSqlSimulacionService();
        $motor = $simulacion->metadataMotor($escuela->escuela_id, $semestre);

        return view('app.escuela.horario.generador.sql_mock', compact('cursos', 'escuela', 'motor', 'semestre'));
    }

    /**
     * Simulación: preparación del motor SQL (mock).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function sqlMockWarmup(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            return response()->json(['ok' => false, 'mensaje' => 'No autorizado'], 403);
        }

        $simulacion = new GeneradorSqlSimulacionService();
        $resultado = $simulacion->ejecutarPasoPreparacion($request->get('paso', 0));

        return response()->json($resultado, !empty($resultado['ok']) ? 200 : 422);
    }

    /**
     * Simulación: programación SQL de un curso (mock).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function sqlMockProgramar(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            return response()->json(['ok' => false, 'mensaje' => 'No autorizado'], 403);
        }

        $curso = $request->get('curso');
        if (!$curso) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Curso no enviado',
            ], 422);
        }

        $simulacion = new GeneradorSqlSimulacionService();
        $resultado = $simulacion->programarCurso($curso);

        return response()->json($resultado, !empty($resultado['ok']) ? 200 : 422);
    }

    /**
     * Generación de horarios por programación con ML.
     *
     * @return \Illuminate\Http\Response
     */
    public function ml(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            if ($escuela->horario()) {
                if ($escuela->horario()->validado) {
                    abort(403, 'Usted ya validó sus horarios');
                }
            }
        }

        $semestre = $this->inicializarSemestre($request);
        $cursos = collect();

        try {
            $handle = DB::connection('sqlsrv')->getPdo();
            $handle->exec('SET QUOTED_IDENTIFIER ON');
            $handle->exec('SET ANSI_WARNINGS ON');
            $handle->exec('SET ANSI_PADDING ON');
            $handle->exec('SET ANSI_NULLS ON');
            $handle->exec('SET CONCAT_NULL_YIELDS_NULL ON');

            $cursos = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_escuela_obtener_cursos_programados_con_restricciones ?,?', [
                $escuela->escuela_id, $semestre
            ]));
            $cursos->map(function ($curso) {
                $curso->curso = encode($curso->curso);
                $curso->estado = false;
                $curso->confianza = null;
                $curso->ambiente_predicho = null;
                $curso->bloque_predicho = null;
                $curso->enforzar_ambiente = $curso->enforzar_ambiente == 1 ? true : false;
                $curso->enforzar_horario = $curso->enforzar_horario == 1 ? true : false;
                return $curso;
            });

            $cursos = $cursos
                ->groupBy(function ($curso) {
                    return implode('|', [
                        $curso->curso_id ?? '',
                        $curso->curricula ?? '',
                        $curso->ciclo ?? '',
                        $curso->seccion ?? '',
                        $curso->grupo ?? '',
                    ]);
                })
                ->map(function ($grupo) {
                    $teoria = $grupo->where('tipo_hora', 'T')->first();
                    $practica = $grupo->where('tipo_hora', 'P')->first();

                    if ($teoria && $practica) {
                        $teoria->tipo_hora = 'T-P';
                        return collect([$teoria]);
                    }

                    return $grupo->values();
                })
                ->flatten(1)
                ->values();
        } catch (\Exception $e) {
            $cursos = collect();
        }

        $simulacion = new GeneradorMlSimulacionService();
        $modelo = $simulacion->metadataModelo($escuela->escuela_id, $semestre);

        return view('app.escuela.horario.generador.ml', compact('cursos', 'escuela', 'modelo', 'semestre'));
    }

    /**
     * Simulación: paso de carga / warmup del modelo ML.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function mlWarmup(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            return response()->json(['ok' => false, 'mensaje' => 'No autorizado'], 403);
        }

        $simulacion = new GeneradorMlSimulacionService();
        $resultado = $simulacion->ejecutarPasoCarga($request->get('paso', 0));

        return response()->json($resultado, !empty($resultado['ok']) ? 200 : 422);
    }

    /**
     * Simulación: inferencia ML de un curso.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function mlInferir(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            return response()->json(['ok' => false, 'mensaje' => 'No autorizado'], 403);
        }

        $curso = $request->get('curso');
        if (!$curso) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Curso no enviado',
            ], 422);
        }

        $umbral = $request->get('umbral', 0.85);
        $simulacion = new GeneradorMlSimulacionService();
        $resultado = $simulacion->inferirCurso($curso, $umbral);

        return response()->json($resultado, !empty($resultado['ok']) ? 200 : 422);
    }

    /**
     * Generación por plantilla del semestre anterior.
     *
     * @return \Illuminate\Http\Response
     */
    public function plantilla(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            if ($escuela->horario()) {
                if ($escuela->horario()->validado) {
                    abort(403, 'Usted ya validó sus horarios');
                }
            }
        }

        $semestre = $this->inicializarSemestre($request);
        $cursos = $this->cargarCursosGenerador($escuela, $semestre);

        $simulacion = new GeneradorPlantillaSimulacionService();
        $semestreOrigen = $simulacion->semestreAnterior($semestre);
        $plantilla = $simulacion->metadataPlantilla($escuela->escuela_id, $semestre, $semestreOrigen);

        return view('app.escuela.horario.generador.plantilla', compact(
            'cursos', 'escuela', 'plantilla', 'semestre', 'semestreOrigen'
        ));
    }

    /**
     * Simulación: carga de plantilla del semestre origen.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function plantillaWarmup(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            return response()->json(['ok' => false, 'mensaje' => 'No autorizado'], 403);
        }

        $simulacion = new GeneradorPlantillaSimulacionService();
        $resultado = $simulacion->ejecutarPasoCarga($request->get('paso', 0));

        return response()->json($resultado, !empty($resultado['ok']) ? 200 : 422);
    }

    /**
     * Simulación: aplicar plantilla a un curso.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function plantillaAplicar(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            return response()->json(['ok' => false, 'mensaje' => 'No autorizado'], 403);
        }

        $curso = $request->get('curso');
        if (!$curso) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Curso no enviado',
            ], 422);
        }

        $simulacion = new GeneradorPlantillaSimulacionService();
        $resultado = $simulacion->aplicarCurso($curso);

        return response()->json($resultado, !empty($resultado['ok']) ? 200 : 422);
    }

    /**
     * Generación por programación de restricciones (CSP).
     *
     * @return \Illuminate\Http\Response
     */
    public function csp(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            if ($escuela->horario()) {
                if ($escuela->horario()->validado) {
                    abort(403, 'Usted ya validó sus horarios');
                }
            }
        }

        $semestre = $this->inicializarSemestre($request);
        $cursos = $this->cargarCursosGenerador($escuela, $semestre);

        $simulacion = new GeneradorCspSimulacionService();
        $solver = $simulacion->metadataSolver($escuela->escuela_id, $semestre);

        return view('app.escuela.horario.generador.csp', compact('cursos', 'escuela', 'solver', 'semestre'));
    }

    /**
     * Simulación: warmup del solver CSP.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function cspWarmup(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            return response()->json(['ok' => false, 'mensaje' => 'No autorizado'], 403);
        }

        $simulacion = new GeneradorCspSimulacionService();
        $resultado = $simulacion->ejecutarPasoCarga($request->get('paso', 0));

        return response()->json($resultado, !empty($resultado['ok']) ? 200 : 422);
    }

    /**
     * Simulación: resolver asignación CSP de un curso.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function cspResolver(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            return response()->json(['ok' => false, 'mensaje' => 'No autorizado'], 403);
        }

        $curso = $request->get('curso');
        if (!$curso) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Curso no enviado',
            ], 422);
        }

        $simulacion = new GeneradorCspSimulacionService();
        $resultado = $simulacion->resolverCurso($curso);

        return response()->json($resultado, !empty($resultado['ok']) ? 200 : 422);
    }

    /**
     * Carga cursos programados para las vistas del generador digital.
     *
     * @param  Escuela $escuela
     * @param  string  $semestre
     * @return \Illuminate\Support\Collection
     */
    protected function cargarCursosGenerador(Escuela $escuela, $semestre)
    {
        $cursos = collect();

        try {
            $handle = DB::connection('sqlsrv')->getPdo();
            $handle->exec('SET QUOTED_IDENTIFIER ON');
            $handle->exec('SET ANSI_WARNINGS ON');
            $handle->exec('SET ANSI_PADDING ON');
            $handle->exec('SET ANSI_NULLS ON');
            $handle->exec('SET CONCAT_NULL_YIELDS_NULL ON');

            $cursos = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_escuela_obtener_cursos_programados_con_restricciones ?,?', [
                $escuela->escuela_id, $semestre
            ]));
            $cursos->map(function ($curso) {
                $curso->curso = encode($curso->curso);
                $curso->estado = false;
                $curso->error = null;
                $curso->procesando = false;
                $curso->revisar = false;
                $curso->enforzar_ambiente = $curso->enforzar_ambiente == 1 ? true : false;
                $curso->enforzar_horario = $curso->enforzar_horario == 1 ? true : false;
                return $curso;
            });

            $cursos = $cursos
                ->groupBy(function ($curso) {
                    return implode('|', [
                        $curso->curso_id ?? '',
                        $curso->curricula ?? '',
                        $curso->ciclo ?? '',
                        $curso->seccion ?? '',
                        $curso->grupo ?? '',
                    ]);
                })
                ->map(function ($grupo) {
                    $teoria = $grupo->where('tipo_hora', 'T')->first();
                    $practica = $grupo->where('tipo_hora', 'P')->first();

                    if ($teoria && $practica) {
                        $teoria->tipo_hora = 'T-P';
                        return collect([$teoria]);
                    }

                    return $grupo->values();
                })
                ->flatten(1)
                ->values();
        } catch (\Exception $e) {
            $cursos = collect();
        }

        return $cursos;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Escuela $escuela, Request $request)
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $curso = (object)$request->get('curso');
        $numero_seccion = $curso->seccion;
        $seccion = CursoProgramado::where('Escuela', $curso->escuela_id)->where('Curso', $curso->curso_id)
            ->where('Curricula', $curso->curricula)->where('tipo', '!=', 'H')->where('Semestre', $semestre)
            ->where('Seccion', $curso->seccion)->first();
        $grupos = CursoProgramadoGrupo::where('Escuela', $curso->escuela_id)->where('Curso', $curso->curso_id)
            ->where('Curricula', $curso->curricula)->where('Semestre', $semestre)
            ->where('Seccion', $curso->seccion)->get();
        $ambiente = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_escuela_curso_obtener_prioridad_ambientes ?,?', [
            $curso->id, $semestre
        ]))->first();
        if (!$ambiente || !$seccion || $grupos->count() == 0) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Sin ambiente, sección o grupos disponibles para programar',
                'curso_id' => isset($curso->curso_id) ? $curso->curso_id : null,
            ], 422);
        }

        $distribuciones = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_horarios_curso_obtener_separacion ?,?,?,?,?,?', [
            '01', $curso->escuela_id, $curso->curricula, $curso->curso_id, $semestre, $numero_seccion
        ]));

        $mensaje = null;

        try {
            if ($distribuciones->whereLoose('TipoHora', 'T-P')->count() > 0) {
                $trabajador = $seccion->TrabajadorTeoria;
                $distribucion = $distribuciones->whereLoose('TipoHora', 'T-P')->first();
                $horario = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_genera_horarios_dias_obten_distribucion ?,?,?,?,?,?,?,?,?', [
                    '01', $distribucion->Escuela, $distribucion->Curricula, $distribucion->Curso, $semestre,
                    $trabajador, $distribucion->Seccion, 3, 'T'
                ]))->first();

                DB::connection('sqlsrv')
                    ->select("spIT_CACargaLectivaNuevo ?,?,?,?,?,?,?,?,?,?,?,?", array('01', $distribucion->Escuela,
                        $distribucion->Curricula, $distribucion->Curso, $semestre, $distribucion->Seccion
                    , 1, $horario->hora_minima, $horario->ambiente_id, 'T', $trabajador, 2));
                $trabajador_practica = $grupos->whereLoose('Grupo', $distribucion->Grupo)->first();
                DB::connection('sqlsrv')
                    ->select("spIT_CACargaLectivaNuevo ?,?,?,?,?,?,?,?,?,?,?,?", array('01', $distribucion->Escuela,
                        $distribucion->Curricula, $distribucion->Curso, $semestre, $distribucion->Seccion
                    , $distribucion->Grupo, $horario->hora_minima + 1, $horario->ambiente_id, 'P', $trabajador_practica ? $trabajador_practica->Trabajador : null, 2));
                $resultado = DB::connection('sqlsrv')
                    ->select("spIT_CACargaLectivaNuevo ?,?,?,?,?,?,?,?,?,?,?,?", array('01', $distribucion->Escuela,
                        $distribucion->Curricula, $distribucion->Curso, $semestre, $distribucion->Seccion
                    , $distribucion->Grupo, $horario->hora_minima + 2, $horario->ambiente_id, 'P', $trabajador_practica ? $trabajador_practica->Trabajador : null, 2));

                $mensaje = ($resultado != null) ? encode($resultado[0]->mensaje) : 'Error...';
            } else {
                foreach ($distribuciones as $distribucion) {
                    $tipoDistribucion = isset($distribucion->TipoHora) ? $distribucion->TipoHora : null;

                    // Con T-P se procesa cada distribución según su TipoHora (T o P).
                    $procesarT = ($curso->tipo_hora == 'T')
                        || ($curso->tipo_hora == 'T-P' && ($tipoDistribucion === null || $tipoDistribucion == 'T'));
                    $procesarP = ($curso->tipo_hora == 'P')
                        || ($curso->tipo_hora == 'T-P' && ($tipoDistribucion === null || $tipoDistribucion == 'P'));

                    if ($procesarT) {
                        $trabajador = $seccion->TrabajadorTeoria;
                        $horario = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_genera_horarios_dias_obten_distribucion ?,?,?,?,?,?,?,?,?', [
                            '01', $distribucion->Escuela, $distribucion->Curricula, $distribucion->Curso, $semestre,
                            $trabajador, $distribucion->Seccion, $distribucion->Horas, 'T'
                        ]))->first();

                        for ($i = $horario->hora_minima; $i <= $horario->hora_maxima; $i++) {
                            $resultado = DB::connection('sqlsrv')
                                ->select("spIT_CACargaLectivaNuevo ?,?,?,?,?,?,?,?,?,?,?,?", array('01', $distribucion->Escuela,
                                    $distribucion->Curricula, $distribucion->Curso, $semestre, $distribucion->Seccion
                                , 1, $i, $horario->ambiente_id, 'T', $trabajador, 2));
                        }
                        $mensaje = ($resultado != null) ? encode($resultado[0]->mensaje) : 'Error...';
                        if (strtolower(trim($mensaje)) !== 'ok') {
                            break;
                        }
                    }
                    if ($procesarP) {
                        $trabajador_practica = $grupos->whereLoose('Grupo', $distribucion->Grupo)->first();
                        $trabajadorId = $trabajador_practica ? $trabajador_practica->Trabajador : null;
                        $horario = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_genera_horarios_dias_obten_distribucion ?,?,?,?,?,?,?,?,?', [
                            '01', $distribucion->Escuela, $distribucion->Curricula, $distribucion->Curso, $semestre,
                            $trabajadorId, $distribucion->Seccion, $distribucion->Horas, 'P'
                        ]))->first();

                        for ($i = $horario->hora_minima; $i <= $horario->hora_maxima; $i++) {
                            $resultado = DB::connection('sqlsrv')
                                ->select("spIT_CACargaLectivaNuevo ?,?,?,?,?,?,?,?,?,?,?,?", array('01', $distribucion->Escuela,
                                    $distribucion->Curricula, $distribucion->Curso, $semestre, $distribucion->Seccion
                                , $distribucion->Grupo, $i, $horario->ambiente_id, 'P', $trabajadorId, 2));
                        }
                        $mensaje = ($resultado != null) ? encode($resultado[0]->mensaje) : 'Error...';
                        if (strtolower(trim($mensaje)) !== 'ok') {
                            break;
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Error al procesar la petición a la base de datos: ' . $e->getMessage(),
                'curso_id' => isset($curso->curso_id) ? $curso->curso_id : null,
            ], 500);
        }

        if ($mensaje === null) {
            $mensaje = 'Sin distribuciones para programar';
        }

        $ok = strtolower(trim($mensaje)) === 'ok';

        return response()->json([
            'ok' => $ok,
            'mensaje' => $mensaje,
            'curso_id' => isset($curso->curso_id) ? $curso->curso_id : null,
            'tipo_hora' => isset($curso->tipo_hora) ? $curso->tipo_hora : null,
        ], $ok ? 200 : 422);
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
     * @param Escuela $escuela
     * @param $semestre
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit(Escuela $escuela, $curso, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $curso = Curso::where('curso_id', $curso)->first();
       
        $ambientes_programados = AmbienteCurso::where('curso_id', $curso->curso_id)
        ->select('ambiente_id as Ambiente')->pluck('Ambiente');
        $ambientes = AmbienteSemestre::select('AmbienteSemestre.Ambiente as codigo', 'Ambiente.Descripcion as nombre', 'Ambiente.Capacidad as capacidad')
            ->join('Ambiente', 'AmbienteSemestre.Ambiente', '=', 'Ambiente.Ambiente')
            ->where('AmbienteSemestre.Escuela', $escuela->escuela_id)->where('AmbienteSemestre.Semestre', $semestre)
            ->get();

        $ambientes->map(function ($ambiente) {
            $ambiente->seleccionado = false;
            $ambiente->nombre = encode($ambiente->nombre);
            return $ambiente;
        });

        return compact('ambientes', 'ambientes_programados');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Escuela $escuela, $curso, Request $request)
    {
        $curso = Curso::where('curso_id', $curso)->first();
        $datos = $request->get('ambientes');

        AmbienteCurso::where('curso_id', $curso->curso_id)->delete();
        foreach ($datos as $ambiente) {
            AmbienteCurso::create([
                'curso_id' => $curso->curso_id,
                'ambiente_id' => $ambiente
            ]);
        }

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

    //Ricardo sanchez borrar 5 a 6  ponr 7 a 8
}
