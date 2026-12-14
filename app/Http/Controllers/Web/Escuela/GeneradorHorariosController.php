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

class GeneradorHorariosController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            if($escuela->horario()){
                if($escuela->horario()->validado){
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

        return view('app.escuela.horario.generador.index', compact('cursos', 'escuela'));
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
            return 'vacio';
        }
        $ambiente = $ambiente->ambiente_id;

        $distribuciones = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_horarios_curso_obtener_separacion ?,?,?,?,?,?', [
            '01', $curso->escuela_id, $curso->curricula, $curso->curso_id, $semestre, $numero_seccion
        ]));
        if ($distribuciones->whereLoose('TipoHora', 'T-P')->count() > 0) {
            //abort(403);
            $trabajador = $seccion->TrabajadorTeoria;
            $distribucion = $distribuciones->whereLoose('TipoHora', 'T-P')->first();
            $horario = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_genera_horarios_dias_obten_distribucion ?,?,?,?,?,?,?,?,?', [
                '01', $distribucion->Escuela, $distribucion->Curricula, $distribucion->Curso, $semestre,
                $trabajador, $distribucion->Seccion, 3, 'T'
            ]))->first();
            try {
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

                if ($resultado != Null) {
                    $mensaje = encode($resultado[0]->mensaje);
                } else {
                    $mensaje = "Error...";
                }
            } catch (Exception $e) {
                echo $e;
                exit();
                $mensaje = "Error al procesar la petición a la base de datos";
            }
        } else {
            foreach ($distribuciones as $distribucion) {
                if ($curso->tipo_hora == 'T') {
                    $trabajador = $seccion->TrabajadorTeoria;
                   
                    $horario = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_genera_horarios_dias_obten_distribucion ?,?,?,?,?,?,?,?,?', [
                        '01', $distribucion->Escuela, $distribucion->Curricula, $distribucion->Curso, $semestre,
                        $trabajador, $distribucion->Seccion, $distribucion->Horas, 'T'
                    ]))->first();
                    try {
                        for ($i = $horario->hora_minima; $i <= $horario->hora_maxima; $i++) {
                            $resultado = DB::connection('sqlsrv')
                                ->select("spIT_CACargaLectivaNuevo ?,?,?,?,?,?,?,?,?,?,?,?", array('01', $distribucion->Escuela,
                                    $distribucion->Curricula, $distribucion->Curso, $semestre, $distribucion->Seccion
                                , 1, $i, $horario->ambiente_id, 'T', $trabajador, 2));
                        }
                        if ($resultado != Null) {
                            $mensaje = encode($resultado[0]->mensaje);
                        } else {
                            $mensaje = "Error...";
                        }
                    } catch (Exception $e) {
                        echo $e;
                        exit();
                        $mensaje = "Error al procesar la petición a la base de datos";
                    }
                }
                if ($curso->tipo_hora == 'P') {
                    $trabajador_practica = $grupos->whereLoose('Grupo', $distribucion->Grupo)->first();
                    $horario = collect(DB::connection('sqlsrv')->select('EXEC horarios.kw_genera_horarios_dias_obten_distribucion ?,?,?,?,?,?,?,?,?', [
                        '01', $distribucion->Escuela, $distribucion->Curricula, $distribucion->Curso, $semestre,
                        $trabajador_practica, $distribucion->Seccion, $distribucion->Horas, 'P'
                    ]))->first();
                    try {
                        for ($i = $horario->hora_minima; $i <= $horario->hora_maxima; $i++) {
                            $resultado = DB::connection('sqlsrv')
                                ->select("spIT_CACargaLectivaNuevo ?,?,?,?,?,?,?,?,?,?,?,?", array('01', $distribucion->Escuela,
                                    $distribucion->Curricula, $distribucion->Curso, $semestre, $distribucion->Seccion
                                , $distribucion->Grupo, $i, $horario->ambiente_id, 'P', $trabajador_practica, 2));
                        }
                        if ($resultado != Null) {
                            $mensaje = encode($resultado[0]->mensaje);
                        } else {
                            $mensaje = "Error...";
                        }
                    } catch (Exception $e) {
                        echo $e;
                        exit();
                        $mensaje = "Error al procesar la petición a la base de datos";
                    }
                }

            }
        }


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
