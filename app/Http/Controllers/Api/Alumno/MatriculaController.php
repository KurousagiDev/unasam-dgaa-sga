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
        //   $this->middleware('matricula_habilitada', ['only' => ['edit', 'store']]);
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
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function create(Alumno $alumno, Request $request)
    {

        $semestre = $this->inicializarSemestre($request);
        if (user()->administrador()) {
            list($ciclo_maximo, $cursos) = $this->obtenCursosDisponibles2($alumno, $semestre);
        } else {
            list($ciclo_maximo, $cursos) = $this->obtenCursosDisponibles2($alumno, $semestre);
        }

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

        $justificacion = $alumno->justificaciones_matricula_especial()->select('id', DB::raw('CAST(justificacion AS VARCHAR(1000)) AS justificacion'))->first();
        $justificacion = $justificacion ? encode($justificacion->justificacion) : '';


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

        $this->authorizeForUser(user(), 'matricular', [$alumno, $semestre]);


        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();
      
        if (!user()->administrador()) {
            if (!$estado_alumno->puede_matricularse) {
                return response(['message' => 'Alumno Desactivado'], 403);
            }
            /*if($estado_alumno->estado_id != 42){

            }*/
        }
        /**
         * No revisar la capacidad para estos alumnos
         */
        if (guard() == 'admin') {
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
        if (!$valida_matricula->estado) {
            $alumno->errores_matricula()->create([
                'semestre' => $semestre,
                'tipo' => 'Otro',
                'detalle' => $request->get('curso') . '-' . decode($valida_matricula->mensaje)
            ]);
            return response([
                'message' => $valida_matricula->mensaje
            ], 403);
        }
        if ($alumno->rendimientosSinCurricula($semestre)->get()->count() >= config('settings.numero_maximo_cursos') && !$sin_restricciones_capacidad) {
            return response([
                'message' => 'No puede matricularse a más de ' . $alumno->rendimientosSinCurricula($semestre)->get()->count() . ' cursos'
            ], 403);
        }


        if (!user()->administrador()) {
            if (!$valida_matricula->estado) {
                $alumno->errores_matricula()->create([
                    'semestre' => $semestre,
                    'tipo' => 'Otro',
                    'detalle' => $request->get('curso') . '-' . decode($valida_matricula->mensaje)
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
                'detalle' => $request->get('curso') . '-' . decode($error)
            ]);
            return response([
                'message' => $error,
                'cantidad' => count($cruces)
            ], 403);
        }

        /**
         * Revisa si la capacidad esta cumplida
         */

        list($carga_completa, $capacidad) = $this->revisaCapacidadGrupo($alumno, $request, $semestre);

        if ($carga_completa == 0 && !$sin_restricciones_capacidad) {
            $alumno->errores_matricula()->create([
                'semestre' => $semestre,
                'tipo' => 'Cupos',
                'detalle' => $request->get('curso') . '-' . decode('No se puede matricular a este curso, su capacidad esta completa') . ' - ' . $capacidad
            ]);
            return response([
                'message' => 'No se puede matricular a este curso, su capacidad esta completa. ' . $capacidad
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
        $extra = $sin_restricciones_capacidad ? 'Sin restriccion capacidad. ' : '';
        $extra = $extra . ($sin_restricciones_horario ? 'Sin restriccion horario. ' : '');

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
            'Observaciones' => ($request->has('motivo') ? $request->get('motivo') : 'Matrícula 2026-1.') . ' - ' . $extra,
            /*   TODO
            Este es el caso normal
            'modificable' => guard()=='admin'?false:true,*/
            'modificable' => guard() == 'admin' ? true : true,
            'adicional' => 0
        ]);

        $rendimiento = Rendimiento::where('Alumno', $alumno->getId())
        ->where('Semestre', $semestre)
        ->where('Curricula', $request->get('curricula'))
        ->where('Escuela', $request->get('escuela'))
        ->where('Curso', $request->get('curso'))
        ->where('Seccion', explode('-', $request->get('seccion'))[0] ?: '1')
        ->where('Grupo', explode('-', $request->get('seccion'))[1] ?: '1')
        ->where('TipoAprobado', 'M')
        ->first();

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

        $rendimiento = Rendimiento::findOrFail($id);
        $this->authorizeForUser(user(), 'puede_realizar_retiro_materias', [$alumno->escuela, $rendimiento->Semestre]);

        $en_riesgo_academico = config('settings.retiro_materias_riesgo');

        $rendimiento_audit = $rendimiento->toArray();
        $rendimiento_audit['razon_eliminacion'] = 'Retiro de materias ' . ($en_riesgo_academico ? '10ma' : '4ta') . ' semana';
        $rendimiento_audit['usuario'] = user()->getName();
        $rendimiento_audit['fecha_eliminacion'] = Carbon::now()->toDateTimeString();

        if ($en_riesgo_academico) {
            if (user()->cannot('retirar_en_riesgo', $rendimiento)) {
                return response([
                    'msg' => 'Solo puede seleccionar cursos en riesgo académico'
                ], 401);
            }
        } else {

            if (!user()->administrador()) {
                $materias_eliminadas = $alumno->retiros_materia()->where('semestre', $rendimiento->Semestre)->count();
                if ($materias_eliminadas > 0) {
                    return response([
                        'msg' => 'Solo se puede retirar de una materia'
                    ], 403);
                }
            }

           // if (!user()->administrador_general()) {
                $materias_eliminadas = $alumno->retiros_materia()->with('rendimiento')->get();
                $materias = $materias_eliminadas->whereLoose('rendimiento.Curso', $rendimiento->Curso)->count();
                if ($materias > 0) {
                    return response([
                        'msg' => 'Solo se puede retirar una vez de cada materia'
                    ], 403);
                }
           // }
        }


        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_show ?, ?', [$alumno->codigo, $rendimiento->Semestre]);
        $cursos = collect($this->convierteConsultaAObjeto($cursos));

        $curso = $cursos->whereLoose('codigo', $rendimiento->Curso)->first();


        $rendimiento_audit = RendimientoEliminado::create($rendimiento_audit);

        $alumno->retiros_materia()->create([
            'retirador_id' => user()->getId(),
            'retirador_type' => get_class(user()),
            'semestre' => $rendimiento_audit->Semestre,
            'rendimiento_eliminado_id' => $rendimiento_audit->Rendimiento,
            'motivo' => 'Retiro de materias ' . ($en_riesgo_academico ? '10ma' : '4ta') . ' semana'
        ]);

        $rendimiento->delete();

        return response([
            'msg' => 'Eliminado.'
        ], 200);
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

        $grupos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_create_obtener_todos_grupos_alumno ?,?', [$semestre, $alumno->escuela->id]);
        $grupos = $this->convierteConsultaAObjeto($grupos);
        $ciclo_maximo = $this->obtenerCicloMaximo($alumno, $semestre);
        $vez_maxima = $cursos->max('veces');
        $cursos->map(function ($curso) use ($ciclo_maximo, $vez_maxima, $grupos) {
            if ($vez_maxima >= 3) {
                if ($curso->veces < 3) {
                    $curso->llevable = false;
                    $curso->motivos = $curso->motivos . '\n Solo puede llevar cursos en riesgo académico.';
                }
            }

            if ($curso->curso->ciclo->valor > $ciclo_maximo) {
                $curso->llevable = false;
                $curso->motivos = $curso->motivos . '\n Sólo puede llevar materias hasta el ciclo: ' . $ciclo_maximo;
            }
            $curso->grupos = collect([]);
            if ($curso->llevable || user()->administrador()) {
                /*
                $curso->grupos = $this->convierteConsultaAObjeto(DB::connection('sqlsrv')->select(
                    'EXEC sga.kw_alumno_matricula_create_obtener_grupos ?,?',
                    [$curso->curso->id, $semestre]
                ));
                */
                $curso->grupos = $grupos->whereLoose('curso_id', $curso->curso->id)->values();
                if ($curso->grupos->count() == 0) {
                    $curso->llevable = false;
                    $curso->motivos = $curso->motivos . '\n No se aperturó este semestre.';
                }
            }
            $curso->motivos = explode('\n', $curso->motivos);

            return $curso;
        });
        $cursos = $cursos->sortBy('n')->values();
        return [$ciclo_maximo, $cursos];
    }

    private function obtenCursosDisponibles2(Alumno $alumno, $semestre)
    {
        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_create ?,?', [$alumno->getId(), $semestre]);
        $cursos = $this->convierteConsultaAObjeto($cursos);


        $ciclo_maximo = $this->obtenerCicloMaximo($alumno, $semestre);
        $vez_maxima = $cursos->max('veces');
        $cursos->map(function ($curso) use ($ciclo_maximo, $vez_maxima, $semestre) {
            if ($vez_maxima >= 3) {
                if ($curso->veces < 3) {
                    $curso->llevable = false;
                    $curso->motivos = $curso->motivos . '\n Solo puede llevar cursos en riesgo académico.';
                }
            }

            if ($curso->curso->ciclo->valor > $ciclo_maximo) {
                $curso->llevable = false;
                $curso->motivos = $curso->motivos . '\n Sólo puede llevar materias hasta el ciclo: ' . $ciclo_maximo;
            }
            $curso->grupos = collect([]);
            if ($curso->llevable || user()->administrador()) {

                $curso->grupos = $this->convierteConsultaAObjeto(DB::connection('sqlsrv')->select(
                    'EXEC sga.kw_alumno_matricula_create_obtener_grupos ?,?',
                    [$curso->curso->id, $semestre]
                ));

                if ($curso->grupos->count() == 0) {
                    $curso->llevable = false;
                    $curso->motivos = $curso->motivos . '\n No se aperturó este semestre.';
                }
            }
            $curso->motivos = explode('\n', $curso->motivos);

            return $curso;
        });
        $cursos = $cursos->sortBy('n')->values();
        return [$ciclo_maximo, $cursos];
    }


    private function obtenerCicloMaximo(Alumno $alumno, $semestre)
    {
        $ciclos_consecutivos = $this->convierteConsultaAObjeto(DB::connection('sqlsrv')->select('sga.kw_alumno_matricula_ciclos_ofertados ?, ?', [$alumno->codigo, $semestre]));
        $ciclo_maximo = $ciclos_consecutivos->where('es_ciclo_maximo', true)->first();

        return $ciclo_maximo?$ciclo_maximo->ciclo_id:3;
    }

    private function obtenPromediosAnteriores(Alumno $alumno, $semestre)
    {
        $resumen_academico = $alumno->getCondicionAcademica($semestre);

        return $resumen_academico;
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
            return $cruce->Nombre = encode($cruce->Nombre);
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
        $permitido = $carga_completa ? $carga_completa->permitido : 0;
        $capacidad = $carga_completa ? $carga_completa->capacidad : 0;
        
        return [$permitido, $capacidad];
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
        $valida_matricula = collect(DB::connection('sqlsrv')->select("EXEC sga.kw_valida_matricula ?,?,?,?,?,?,?", [
            $alumno->Escuela, $alumno->Curricula, $request->get('curso'), $semestre, $alumno->getId(),
            $promedios->creditos_posibles, config('settings.horas_maximas')
        ]))->first();

        $valida_matricula->mensaje = encode($valida_matricula->mensaje);
        $valida_matricula->estado = $valida_matricula->estado == 1 ? true : false;
        return $valida_matricula;
    }

    public function guardarJustificacionEspecial(Alumno $alumno, Request $request)
    {
        if (guard() != 'admin') {
            abort(403);
        }

        $semestre = $this->inicializarSemestre($request);
        $alumno->justificaciones_matricula_especial()->delete();
        $alumno->justificaciones_matricula_especial()->create([
            'semestre' => $semestre,
            'justificacion' => decode($request->get('justificacion'))
        ]);

        return response([
            'message' => 'Justificación guardada'
        ], 200);
    }
}
