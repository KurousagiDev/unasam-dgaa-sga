<?php

namespace App\Http\Controllers\Api\Alumno;

use App\Alumno;
use App\Boleta;
use App\Ciclo;
use App\Http\Requests\MatriculaRequest;
use App\Models\Sga\MinimoCicloAlumno;
use App\Rendimiento;
use App\RendimientoEliminado;
use App\Semestre;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class MatriculaController extends Controller
{
    use AsignaVariables;


    public function __construct()
    {
        $this->middleware('matricula_habilitada', ['only' => ['edit', 'store']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno)
    {
        $semestres = $alumno->rendimientosSinCurricula()->where('TipoAprobado', 'M')->select('Semestre', 'Escuela')->distinct()->lists('Semestre');
        $ciclos = Ciclo::whereBetween('Valor', [1, 12])->orderBy('Valor')->get();
        return view('pages.alumno.prematricula.index', compact('semestres', 'alumno', 'ciclos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Alumno $alumno
     * @param MatriculaRequest $request
     * @return \Illuminate\Http\Response
     */
    public function create(Alumno $alumno, MatriculaRequest $request)
    {


        $semestre = $this->inicializarSemestre($request);
        list($ciclo_maximo, $cursos) = $this->obtenCursosDisponibles($alumno, $semestre);


        $boleta_matricula = Boleta::where('alumno', $alumno->getId())->where('semestre', $semestre)->where('tipo', 'M')->first();
        $boletas_creditos = Boleta::where('alumno', $alumno->getId())->where('semestre', $semestre)->where('tipo', 'C')->get();

        if (!$boleta_matricula) {
            $boleta_matricula = (object)[
                'numero' => '',
                'monto' => ''
            ];
        }

        $validado = $alumno->pago;

        $promedios = $this->obtenPromediosAnteriores($alumno, $semestre);

        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();

        $curricula_vigente = $alumno->escuela->curriculas()->where('Vigente', 1)->first();
        $curricula = [
            'vigente' => $curricula_vigente == $alumno->Curricula,
            'curricula' => $curricula_vigente ? $curricula_vigente->Curricula : '--'
        ];

        $justificacion = $alumno->justificaciones_matricula_especial()->select('id',DB::raw('CAST(justificacion AS VARCHAR(1000)) AS justificacion'))->first();
        $justificacion = $justificacion?utf8_encode($justificacion->justificacion):'';


        return compact('cursos', 'boleta_matricula', 'boletas_creditos', 'validado', 'ciclo_maximo', 'promedios', 'estado_alumno', 'curricula', 'justificacion');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Alumno $alumno
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Alumno $alumno, MatriculaRequest $request)
    {


        $sin_restricciones_horario = false;
        $sin_restricciones_capacidad = false;
        if (user()->administrador()) {
            $sin_restricciones_horario = $request->has('sin_restricciones_horario') ? $request->get('sin_restricciones_horario') : false;
            $sin_restricciones_capacidad = $request->has('sin_restricciones_capacidad') ? $request->get('sin_restricciones_capacidad') : false;
        }

        $semestre = $this->inicializarSemestre($request);
        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();
        if (!$estado_alumno->puede_matricularse) {
            return response(['message' => 'Alumno Desactivado'], 403);
        }
        if (!user()->administrador()) {

            /*if($estado_alumno->estado_id != 42){

            }*/
        }
        /**
         * No revisar la capacidad para estos alumnos
         */
        if (guard()=='admin') {
            /*if (user()->id == 25) {
              $sin_restricciones_capacidad = true;
            }*/
        }
        if (!user()->administrador()) {
            if ($alumno->pago) {
                return response(['message' => 'No se pueden hacer cambios, la matrícula ya está verificada'], 403);
            }
        }
        $promedios = $this->obtenPromediosAnteriores($alumno, $semestre);

        if ($alumno->matricula_especial) {
            if ($request->get('veces') < 3) {
                return response([
                    'msg' => 'Error'
                ], 403);
            }
        }

        $valida_matricula = $this->revisaValidadMatricula($alumno, $request, $semestre, $promedios);

        if ($alumno->rendimientosSinCurricula($semestre)->get()->count() >= config('settings.numero_maximo_cursos') && !$sin_restricciones_capacidad) {
            return response([
                'message' => 'No puede matricularse a más de dos cursos'
            ], 403);
        }


        if (!user()->administrador()) {
            if (!$valida_matricula->estado) {
                $alumno->errores_matricula()->create([
                    'semestre' => $semestre,
                    'tipo' => 'Otro',
                    'detalle' => utf8_decode($valida_matricula->mensaje)
                ]);
                return response([
                    'message' => $valida_matricula->mensaje
                ], 403);
            }
        }

        /*
         *Revisa si el alumno tiene cruces de horario
    */
        $cruces = $this->revisaCrucesHorario($alumno, $request, $semestre);

        if ($cruces && !$sin_restricciones_horario) {
            $error = 'Tiene un cruce de horarios con: ' . implode(', ', array_column($cruces, 'Nombre')) . ' - ' . implode(', ', array_column($cruces, 'horas'));
            $alumno->errores_matricula()->create([
                'semestre' => $semestre,
                'tipo' => 'Horario',
                'detalle' => utf8_decode($error)
            ]);
            return response([
                'message' => $error,
                'cantidad' => count($cruces)
            ], 403);
        }

        /**
         * Revisa si la capacidad esta cumplida
         */

        $carga_completa = $this->revisaCapacidadGrupo($alumno, $request, $semestre);

        if ($carga_completa == 0 && !$sin_restricciones_capacidad) {
            $alumno->errores_matricula()->create([
                'semestre' => $semestre,
                'tipo' => 'Cupos',
                'detalle' => utf8_decode('No se puede matricular a este curso, su capacidad esta completa')
            ]);
            return response([
                'message' => 'No se puede matricular a este curso, su capacidad esta completa'
            ], 403);
        }

        /*
        if ($request->has('motivo') && $request->get('motivo') == 'Paralelos') {
            $paralelos = Rendimiento::where('Alumno', $alumno->getId())->where('Semestre', $semestre)
                ->where('Observaciones', 'LIKE', 'Paralelos')->count();
            if ($paralelos > 0) {
                return response([
                    'message' => 'No se puede matricular a más de un paralelo'
                ], 403);
            }
        }
*/
        $extra = $sin_restricciones_capacidad?'Sin restriccion capacidad. ':'';
        $extra = $extra . ($sin_restricciones_horario?'Sin restriccion horario. ':'');

/*
        $paralelos = $alumno->rendimientos()->where('Semestre', $semestre)->where('Observaciones','LIKE','Paralel%')->count();

        if ($paralelos > 0 && $request->has('paralelo')){
            return response(['message' => 'Solo puede seleccionar un paralelo'], 403);
        }
        */
        $rendimiento = Rendimiento::create([
            'Alumno' => $alumno->getId(),
            'Curso' => $request->get('curso'),
            'Escuela' => $request->get('escuela'),
            'Curricula' => $request->get('curricula'),
            'Seccion' => explode('-', $request->get('seccion'))[0] ?: '1',
            'Grupo' => explode('-', $request->get('seccion'))[1] ?: '1',
            'Semestre' => $semestre,
            'TipoAprobado' => 'M',
            'Vez' => (int)$request->get('veces') + 1,
            'Promedio' => 0,
            'PromedioAntes' => 0,
            'UsuarioRegistro' => user()->getId(),
            'Aplazado' => 'NP',
            'EsAplazado' => 0,
            'Observaciones' => ($request->has('motivo') ? $request->get('motivo') : 'Matrícula 2021-1.') . ' - ' . $extra,
            /*   TODO
            Este es el caso normal
            'modificable' => guard()=='admin'?false:true,*/
            'modificable' => guard() == 'admin' ? true : true,
            'adicional' => 0
        ]);

        return response([
            'rendimiento' => [
                'seccion' => $rendimiento->Seccion . '-' . $rendimiento->Grupo,
                'id' => $rendimiento->Rendimiento,
                'modificable' => $rendimiento->modificable
            ],
            'message' => $valida_matricula->mensaje
        ], 200);
    }


    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Alumno $alumno, $semestre, MatriculaRequest $request)
    {
        // return view('pages.alumno.matricula.show', compact('cursos', 'alumno', 'semestre','matricula'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Alumno $alumno
     * @param $semestre
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit(Alumno $alumno, $semestre)
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Alumno $alumno
     * @param int $id
     * @return \Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Foundation\Application|\Illuminate\Http\Response|\Symfony\Component\HttpFoundation\Response
     */
    public function destroy(Alumno $alumno, $id)
    {
        if (user()->esConsultas()) {
            return response([
                'message' => 'No se puede modificar'
            ], 403);
        }

        if (!user()->administrador()) {
           /* return response([
                'message' => 'La matrícula no está en las fechas permitidas'
          ], 403);
          */
        }

        if(guard() === 'alumno'){
            abort(403);
        }
        $rendimiento = Rendimiento::findOrFail($id);
          if ($alumno->pago == 1) {
            /*  return response([
                  'message' => 'No se puede modificar, ya está validado'
              ], 401);
            */
          }


        $rendimiento_audit = $rendimiento->toArray();
        //  unset($rendimiento_audit['Rendimiento']);
        $rendimiento_audit['razon_eliminacion'] = utf8_decode('Retiro de materias 10ma semana');
        $rendimiento_audit['usuario'] = user()->getName();
        $rendimiento_audit['fecha_eliminacion'] = Carbon::now()->toDateTimeString();

        if (!user()->administrador()) {
            /*
            $materias_eliminadas = $alumno->retiros_materia()->where('semestre', $rendimiento->Semestre)->count();
            if ($materias_eliminadas > 0) {
                return response([
                    'msg' => 'Solo se puede retirar de una materia'
                ], 401);
            }*/
        }

      //  if (!user()->administrador()) {
            $materias_eliminadas = $alumno->retiros_materia()->with('rendimiento')->get();
            $materias = $materias_eliminadas->whereLoose('rendimiento.Curso', $rendimiento->Curso)->count();
            if ($materias > 0) {
                return response([
                    'msg' => 'Solo se puede retirar una vez de cada materia'
                ], 401);
            }
     //   }

        $curso = $rendimiento->curso;
        $ciclo = $curso->ciclo ? $curso->ciclo->Valor : 1;
        $minimo = MinimoCicloAlumno::select('alumnos_requeridos')->where('escuela_id', (int)$rendimiento->Escuela)
            ->where('semestre', $rendimiento->Semestre)
            ->where('ciclo_minimo', '<=', $ciclo)->where('ciclo_maximo', '>=', $ciclo)
            ->first();

        $minimo = $minimo ? $minimo->alumnos_requeridos : 10;

        $matriculados = Rendimiento::join('CursoProgramado', function ($join) {
            $join->on('CursoProgramado.Escuela', '=', 'Rendimiento.Escuela');
            $join->on('CursoProgramado.Curricula', '=', 'Rendimiento.Curricula');
            $join->on('CursoProgramado.Curso', '=', 'Rendimiento.Curso');
            $join->on('CursoProgramado.Semestre', '=', 'Rendimiento.Semestre');
            $join->on('CursoProgramado.Seccion', '=', "Rendimiento.Seccion");
        })->where('Rendimiento.Semestre', $rendimiento->Semestre)
            ->where('Rendimiento.Escuela', $alumno->Escuela)->where('Rendimiento.TipoAprobado', 'M')
            ->where('Rendimiento.Curso', $rendimiento->Curso)->where('Rendimiento.Curricula', $rendimiento->Curricula)
            ->where('Rendimiento.Seccion', $rendimiento->Seccion)->where('Rendimiento.Semestre', $rendimiento->Semestre)
            ->select('Rendimiento.Alumno')->distinct('Rendimiento.Alumno')->pluck('Alumno')->count();

        if (!user()->administrador()) {
            if ($matriculados - 1 < (int)$minimo) {
                return response([
                    'msg' => 'No se puede eliminar, el curso bajaría del número mínimo de alumnos.',
                    'minimo' => $minimo,
                    'matriculados' => $matriculados
                ], 401);
            }
            //if (user()->getId() != 69)

        }
/*
        if (user()->administrador()) {
            $rendimiento_audit = RendimientoEliminado::create($rendimiento_audit);

            $rendimiento->delete();

            $alumno->retiros_materia()->create([
                'retirador_id' => user()->getId(),
                'retirador_type' => get_class(user()),
                'semestre' => $rendimiento_audit->Semestre,
                'rendimiento_eliminado_id' => $rendimiento_audit->Rendimiento,
                'motivo' => 'Retiro de materias, 4ta semana.'
            ]);

            return response([
                'msg' => 'Eliminado.',
                'minimo' => $minimo,
                'matriculados' => $matriculados
            ], 200);
        }
        */
/*
             
*/
        
                $curso->veces = $alumno->rendimientosSinCurricula()
                    ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')
                    ->where('Semestre', '!=', '2017-0')
                    ->where('Semestre', '!=', '2018-0')
                    ->where('Semestre', '!=', '2019-0')
                    ->where('Semestre', '!=', '2020-0')
                    ->where('Semestre', '!=', '2021-0')
                    ->where('Semestre', '!=', '2022-0')
                    ->count();


                if ($curso->veces >= 3) {

                    $rendimiento_audit = RendimientoEliminado::create($rendimiento_audit);
                    $rendimiento->delete();

                    $alumno->retiros_materia()->create([
                        'retirador_id' => user()->getId(),
                        'retirador_type' => get_class(user()),
                        'semestre' => $rendimiento_audit->Semestre,
                        'rendimiento_eliminado_id' => $rendimiento_audit->Rendimiento,
                        'motivo' => 'Retiro de materias, 10ma semana.'
                    ]);

                    return response([
                        'msg' => 'Eliminado.',
                        'minimo' => $minimo,
                        'matriculados' => $matriculados
                    ], 200);

                }

        return response([
           // 'msg' => 'No se puede eliminar, no está en riesgo académico.',
            'msg' => 'No se puede eliminar.',
            'minimo' => $minimo,
            'matriculados' => $matriculados
        ], 401);


    }

    private function checkIfMatriculaHabilitada($alumno)
    {
    }

    /**
     * @param Alumno $alumno
     * @param $semestre
     * @return array
     */
    private function getPromedioAnterior(Alumno $alumno, $semestre)
    {

    }

    private function obtenCursosDisponibles(Alumno $alumno, $semestre)
    {
        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_create ?,?', [$alumno->getId(), $semestre]);

        $cursos = $this->convierteConsultaAObjeto($cursos);

        $ciclo_estudiante = $cursos->first() ? $cursos->first()->cicloreal : 1;
        $ciclo_maximo = $this->obtenerCicloMaximo($alumno, $semestre, $ciclo_estudiante);
        $vez_maxima = $cursos->max('veces');
        $cursos->map(function ($curso) use ($semestre, $alumno, $ciclo_maximo, $vez_maxima) {
            if ($vez_maxima >= 3) {
                if ($curso->veces < 3) {
                    $curso->llevable = false;
                    $curso->motivos = $curso->motivos . '\n Solo puede llevar cursos en riesgo académico.';
                }
            }

            if ($curso->curso->ciclo->valor > $ciclo_maximo) {
                $curso->llevable = false;
                if (user()->administrador()) {
                    //  $curso->llevable = true;
                }
                $curso->motivos = $curso->motivos . '\n Sólo puede llevar materias hasta el ciclo: ' . $ciclo_maximo;
            }

            if ($curso->veces >= 3) {
                if (!$alumno->reconsiderado) {
                    $alumno->update([
                        'razon_desactivado' => '2020-1 Situación académica en proceso de normalización. (' . $curso->veces . ')',
                        'matricula_especial' => 1
                    ]);
                }
            }

            $curso->grupos = collect([]);
            if ($curso->llevable || user()->administrador()) {
                $curso->grupos = $this->convierteConsultaAObjeto(DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_create_obtener_grupos ?,?',
                    [$curso->curso->id, $semestre]));
                if ($curso->grupos->count() == 0) {
                    $curso->llevable = false;
                    $curso->motivos = $curso->motivos . '\n No se aperturó este semestre.';
                }
            }
            $curso->motivos = explode('\n', $curso->motivos);

            return $curso;
        });
        return [$ciclo_maximo, $cursos];
    }

    private function obtenerCicloMaximo(Alumno $alumno, $semestre, $ciclo_estudiante)
    {
        $semestreoriginalEstudiante = $alumno->rendimientosSinCurriculaSinSemestre()->select('Semestre', 'Alumno')->where('TipoAprobado', 'M')
            ->distinct()->orderBy('Semestre', 'ASC')->first();
        $semestreoriginalEstudiante = $semestreoriginalEstudiante ? $semestreoriginalEstudiante->Semestre : $semestre;
        $semestreoriginalEstudiante = $alumno->SemestreIngreso ? $alumno->SemestreIngreso : $semestreoriginalEstudiante;
        $ciclo_maximo = Semestre::select('Semestre')->where('Semestre', '>=', $semestreoriginalEstudiante)
            ->where('Semestre', 'NOT LIKE', '%-0')->where('Semestre', '<=', $semestre)->where('Activo', 1)->distinct()->count();
        $ciclo_maximo_consulta = DB::connection('sqlsrv')->selectOne('EXEC sga.kw_alumno_matricula_ciclo_maximo_consecutivo ?', [$alumno->getId()]);
        $ciclo_maximo_consecutivo = 12;
        if ($ciclo_maximo_consulta){
            $ciclo_maximo_consecutivo = $ciclo_maximo_consulta->maximo;
        }
        /*
                if ($ciclo_estudiante == 1 || $ciclo_estudiante == 2) {
                    $ciclo_maximo_consecutivo = 5;
                } elseif ($ciclo_estudiante == 3 || $ciclo_estudiante == 4) {
                    $ciclo_maximo_consecutivo = 7;
                } elseif ($ciclo_estudiante == 5 || $ciclo_estudiante == 6) {
                    $ciclo_maximo_consecutivo = 9;
                } elseif ($ciclo_estudiante == 7 || $ciclo_estudiante == 8) {
                    $ciclo_maximo_consecutivo = 11;
                } elseif ($ciclo_estudiante == 9) {
                    $ciclo_maximo_consecutivo = 12;
                } else {
                    $ciclo_maximo_consecutivo = $ciclo_estudiante + 2;
                }
        */
        if (user()->administrador()) {
            //$ciclo_maximo_consecutivo = 12;
        }
        //return compact('ciclo_estudiante','ciclo_maximo','ciclo_maximo_consecutivo','semestreoriginalEstudiante','semestre');

        return $ciclo_maximo < $ciclo_maximo_consecutivo ? $ciclo_maximo : $ciclo_maximo_consecutivo;
    }

    private function obtenPromediosAnteriores(Alumno $alumno, $semestre)
    {
        $promedios = collect(DB::connection('sqlsrv')->select("EXEC sga.kw_alumno_promedio_semestre_anterior ?,?,?,?", [
            $alumno->alumno, $alumno->Escuela, $alumno->Curricula, $semestre
        ]))->first();

        $creditos_posibles = 24;
        $condicion = 'Irregular';
        if ($promedios->creditosmatriculados == $promedios->creditosaprobados) {
            $condicion = 'Regular';
            $creditos_posibles = 24;
        }
        if ($promedios->creditosaprobados >= 12) {
            $condicion = 'Regular';
            $creditos_posibles = 24;
            if ($promedios->promediosemestreanterior >= 13) {
                $condicion = 'Regular excepcional';
                $creditos_posibles = 25;
            }
        }
        if ($promedios->creditos_restantes <= 29 && $condicion != 'Irregular') {
            $condicion = 'Regular última matrícula';
            $creditos_posibles = 29;
        }

        /**
         * 6: Alumnos en riesgo que aprobaron sus cursos
         */
        if ($alumno->forzar_regular == 4) {
            $condicion = 'Regular';
            $creditos_posibles = 24;
        }
        if ($alumno->forzar_regular == 5) {
            $condicion = 'Irregular';
            $creditos_posibles = 16;
        }
        if ($alumno->forzar_regular == 6) {
            $condicion = 'Irregular';
            $creditos_posibles = 24;
        }
        if ($alumno->forzar_regular == 7) {
            $condicion = 'Regular';
            $creditos_posibles = 27;
        }

        $promedios->condicion = $condicion;
        $promedios->creditos_posibles = $creditos_posibles;
        return $promedios;
    }

    /**
     * @param Alumno $alumno
     * @param MatriculaRequest $request
     * @param $semestre
     * @return mixed
     */
    private function revisaCrucesHorario(Alumno $alumno, MatriculaRequest $request, $semestre)
    {
        $cruces = DB::connection('sqlsrv')->select("exec kw_cruce_horario ?,?,?,?,?,?,?", [
            $alumno->getId(), $alumno->Escuela, $alumno->Curricula, $request->get('curso'),
            explode('-', $request->get('seccion'))[0] ?: '1', explode('-', $request->get('seccion'))[1] ?: '1',
            $semestre
        ]);

        array_map(function ($cruce) {
            return $cruce->Nombre = utf8_encode($cruce->Nombre);
        }, $cruces);
        $cruces = json_decode(json_encode($cruces), true);
        return $cruces;
    }

    /**
     * @param Alumno $alumno
     * @param MatriculaRequest $request
     * @param $semestre
     * @return int
     */
    private function revisaCapacidadGrupo(Alumno $alumno, MatriculaRequest $request, $semestre)
    {
        $carga_completa = DB::connection('sqlsrv')->selectOne("exec kw_revisar_capacidad_maxima ?,?,?,?,?,?,?", [
            '01', $alumno->Escuela, $alumno->Curricula, $request->get('curso'), $semestre,
            explode('-', $request->get('seccion'))[0] ?: '1', explode('-', $request->get('seccion'))[1] ?: '1'
        ]);

        $carga_completa = $carga_completa ? $carga_completa->permitido : 0;
        return $carga_completa;
    }

    /**
     * @param Alumno $alumno
     * @param MatriculaRequest $request
     * @param $semestre
     * @param $promedios
     * @return mixed
     */
    private function revisaValidadMatricula(Alumno $alumno, MatriculaRequest $request, $semestre, $promedios)
    {
        $valida_matricula = collect(DB::connection('sqlsrv')->select("EXEC sga.kw_valida_matricula ?,?,?,?,?,?", [
            $alumno->Escuela, $alumno->Curricula, $request->get('curso'), $semestre, $alumno->getId(),
            $promedios->creditos_posibles
        ]))->first();

        $valida_matricula->mensaje = utf8_encode($valida_matricula->mensaje);
        $valida_matricula->estado = $valida_matricula->estado == 1 ? true : false;
        return $valida_matricula;
    }

    public function guardarJustificacionEspecial(Alumno $alumno, Request $request)
    {
        if(guard() != 'admin'){
            abort(403);
        }

        $semestre = $this->inicializarSemestre($request);
        $alumno->justificaciones_matricula_especial()->delete();
        $alumno->justificaciones_matricula_especial()->create([
            'semestre' => $semestre,
            'justificacion' => utf8_decode($request->get('justificacion'))
        ]);

        return response([
            'message' => 'Justificación guardada'
        ], 200);
    }
}