<?php

namespace App\Http\Controllers\Api\Departamento;

use App\CargaLectiva;
use App\CargaLectivaEliminada;
use App\CursoProgramado;
use App\CursoProgramadoEliminado;
use App\CursoProgramadoGrupo;
use App\CursoProgramadoGrupoEliminado;
use App\DepartamentoAcademico;
use App\Models\Audit\CargaModificada;
use App\Rendimiento;
use App\Trabajador;
use DB;

use App\Http\Requests\DepartamentoRequest as Request;
use App\Traits\AsignaVariables;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CargaController extends Controller
{
    use AsignaVariables;

    public function __construct()
    {
        $this->middleware('carga_habilitada', ['only' => ['store', 'update', 'destroy', 'edit']]);
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento, Request $request)
    {
        $semestre = $request->get('semestre');
        $sede = '01';

        $colores = collect(DB::connection('sqlsrv')->table('color')->where('color', '>', '15')->get());
        $docentes = collect(DB::connection('sqlsrv')->select('EXEC kw_departamento_docentes_con_carga ?,?,?', [$sede, $departamento, $semestre]));

        $condiciones = $docentes->unique('condicion')->pluck('condicion')->zip($colores->take($docentes->unique('condicion')->count())->pluck('descripcion'));

        $keys = collect(['nombre', 'color']);
        $condiciones->transform(function ($condicion) use ($keys) {
            return $condicion = $keys->combine($condicion);
        });

        $docentes->map(function ($docente) use ($condiciones) {
            $docente->nombre = encode($docente->nombre);
            $docente->categoria = encode($docente->categoria);
            $docente->cargo = encode($docente->cargo);
            $docente->condicion = encode($docente->condicion);
            $docente->dedicacion = encode($docente->dedicacion);
            $docente->color_condicion = $condiciones->whereLoose('nombre', $docente->condicion)->first()['color'];
            return $docente;
        });
        return $docentes;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($departamento, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = $this->inicializarSemestreAdelantado();

        $docentes = $this->fetchDocentes($departamento);
        $cursos = $this->fetchCursos($departamento, $semestre);

        return response([
            'docentes' => $docentes,
            'cursos' => $cursos
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request|\Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $this->validate($request, [
            'curso.Escuela' => 'required',
            'curso.Curricula' => 'required',
            'curso.Curso' => 'required'
        ]);
        if (user()->esConsultas()) {
            abort(403);
        }
        list($semestre, $sede) = $this->recolectarParametros($request);
        $tipo = $this->asignarVariable('tipo', 'T', $request);
        $curso = (object)$request->get('curso');
        $seccion = (object)$request->get('seccion');
        $docente = Trabajador::find($seccion->Trabajador);


        if ($tipo == 'T') {
            $docente = Trabajador::find($seccion->TrabajadorTeoria);
            if ($docente) {

                $cursos_con_docente = $docente->cursoprogramadosinhijos($semestre)->distinct()->count();
                $cursos_maximos_docente = 200;
                if (user()->administrador()) {
                    $cursos_maximos_docente = 500;
                }
                if ($cursos_con_docente >= $cursos_maximos_docente) {
                    /**return response([
                             'mensaje' => 'No puede asignar más +de 2 cursos a un docente.'
                         ], 401);**/
                }
                /*if (in_array($docente->DepartamentoAcademico, ['56', '57', '68'])) {
                         $dicto_ciclo_pasado = CursoProgramado::where('Escuela', $curso->Escuela)
                             ->where('Curricula', $curso->Curricula)->where('Curso', $curso->Curso)
                             ->where('TrabajadorTeoria', $seccion->TrabajadorTeoria)
                             ->where('Semestre', '2021-1')
                             ->first();
                         $dicto_ciclo_pasado = $dicto_ciclo_pasado ? true : false;

                         if ($dicto_ciclo_pasado) {
                             return response([
                                 'mensaje' => 'El docente dictó este curso el semestre pasado. Art.5.2.6 Directiva 2020-0'
                             ], 401);
                         }
                     }*/
            }
        }



        if ($tipo == 'T') {
            return $this->guardarSeccion($seccion, $sede, $curso, $semestre);
        }
        if ($tipo == 'P') {
            return $this->guardarGrupo($seccion, $sede, $curso, $semestre);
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
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($departamento, $id, Request $request)
    {
        $secciones = [1, 2, 3, 4, 5, 6, 7, 8, 9];

        $tipo = $this->asignarVariable('tipo', 'T', $request);

        if ($tipo == 'T') {
            $curso = CursoProgramado::findOrFail($id);
            $curso->justificacion_no_presencial = encode($curso->justificacion_no_presencial);
            return response([
                'seccion' => $curso,
                'secciones' => $secciones
            ], 200);
        } else {
            $curso = CursoProgramadoGrupo::findOrFail($id);
            return response([
                'grupo' => $curso,
                'grupos' => $secciones
            ], 200);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update($departamento, $id, Request $request)
    {

        if ($request->get('tipo') == 'T') {

            $curso = CursoProgramado::findOrFail($id);

            if (!user()->administrador()) {
                if (!$curso->modificable) {
                    return response([
                        'mensaje' => 'No puede eliminar o modificar la carga ya programada'
                    ], 403);
                }
            }
            $datos_originales = [
                'trabajador' => $curso->Trabajador,
                'trabajador_teoria' => $curso->TrabajadorTeoria,
                'seccion' => $curso->Seccion,
                'grupo' => $curso->Grupo,
                'tipo' => $curso->tipo
            ];

            $datos = $request->get('seccion');

            $cruzeHorario = DB::connection('sqlsrv')->selectOne("SELECT COUNT(c.Semestre) AS cantidad FROM cargalectivazet c WHERE c.sede=? AND c.escuela=? AND c.curricula=?
                    AND c.curso=? AND c.seccion=? AND c.semestre=? AND c.tipohora='T' AND c.horario in
                    (SELECT horario FROM cargalectivazet WHERE sede=? AND semestre=?
                    AND Trabajador=?)", array(
                $curso->Sede,
                $curso->Escuela,
                $curso->Curricula,
                $curso->Curso,
                $curso->Seccion,
                $curso->Semestre,
                $curso->Sede,
                $curso->Semestre,
                $request->get('seccion')['TrabajadorTeoria']
            ));


            $existeCruze = false;
            if ($request->get('seccion')['TrabajadorTeoria'] != $curso->TrabajadorTeoria) {
                $existeCruze = $cruzeHorario->cantidad > 0;
            }

            if ($existeCruze) {

                return response([
                    'mensaje' => 'El docente tiene cruces de horarios'
                ], 403);
            }

            $docente = Trabajador::find($request->get('seccion')['TrabajadorTeoria']);
            if ($docente) {
                $cursos_con_docente = $docente->cursoprogramadosinhijos($curso->Semestre)->distinct()->count();
                /*
                $cursos_maximos_docente = 200;
                if(user()->administrador()){
                    $cursos_maximos_docente = 50;
                }
                if ($cursos_con_docente >= $cursos_maximos_docente) {
                    return response([
                        'mensaje' => 'No puede asignar más de 2 cursos a un docente. Art.5.2.2 Directiva 2020-0'
                    ], 401);
                }

                if (in_array($docente->DepartamentoAcademico, ['56', '57', '68'])) {
                    $dicto_ciclo_pasado = CursoProgramado::where('Escuela', $curso->Escuela)
                        ->where('Curricula', $curso->Curricula)->where('Curso', $curso->Curso)
                        ->where('TrabajadorTeoria', $request->get('seccion')['TrabajadorTeoria'])
                        ->where('Semestre', '2019-2')
                        ->first();
                    $dicto_ciclo_pasado = $dicto_ciclo_pasado ? true : false;

                    if ($dicto_ciclo_pasado) {
                        return response([
                            'mensaje' => 'El docente dictó este curso el semestre pasado. Art.5.2.6 Directiva 2020-0'
                        ], 401);
                    }
                }
                */
            }



            $docente = $docente ? encode($docente->NombreCompleto) : '-- Sin asignacion --';

            $datos['Nombredocente'] = $docente;
            $datos['TrabajadorTeoria'] = $datos['TrabajadorTeoria'] ? $datos['TrabajadorTeoria'] : null;
            $datos['Trabajador'] = $datos['Trabajador'] ? $datos['Trabajador'] : null;
            $curso->update($datos);

            CargaModificada::create([
                'curso_programado_id' => $curso->CursoProgramado,
                'curso_programado_type' => 'App\CursoProgramado',
                'docente' => $datos_originales['trabajador_teoria'],
                'seccion' => $datos_originales['seccion'],
                'grupo' => null,
                'tipo' => $datos_originales['tipo'],
                'docente_acta' => $datos_originales['trabajador'],
                'docente_nuevo' => $datos['TrabajadorTeoria'],
                'seccion_nuevo' => $datos['Seccion'],
                'grupo_nuevo' => null,
                'tipo_nuevo' =>  $curso->tipo,
                'modificador_type' =>  get_class(user()),
                'modificador_id' =>  user()->getId(),
                'docente_acta_nuevo' => $datos['Trabajador']
            ]);


            $grupos = CursoProgramadoGrupo::where('Semestre', $curso->Semestre)->where('Curso', $curso->Curso)
                ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                ->where('Seccion', $curso->Seccion)
                ->get();
            $curso->grupos = $grupos;
            $curso->nombre_docente = $docente;

            return response([
                'seccion' => $curso
            ], 200);
        }
        if ($request->get('tipo') == 'P') {
            $curso = CursoProgramadoGrupo::findOrFail($id);

            if (!user()->administrador()) {
                if (!$curso->modificable) {
                    return response([
                        'mensaje' => 'No puede eliminar o modificar la carga ya programada'
                    ], 403);
                }
            }
            $datos_originales = [
                'trabajador' => $curso->Trabajador,
                'seccion' => $curso->Seccion,
                'grupo' => $curso->Grupo,
                'tipo' => $curso->tipo
            ];

            $datos = $request->get('grupo');

            $cruzeHorario = DB::connection('sqlsrv')->selectOne("SELECT COUNT(c.Semestre) AS cantidad FROM cargalectivazet c WHERE c.sede=? AND c.escuela=? AND c.curricula=?
                    AND c.curso=? AND c.seccion=? AND C.Grupo = ? AND c.semestre=? AND c.tipohora='P' AND c.horario in
                    (SELECT horario FROM cargalectivazet WHERE sede=? AND semestre=?
                    AND Trabajador=?)", array(
                $curso->Sede,
                $curso->Escuela,
                $curso->Curricula,
                $curso->Curso,
                $curso->Seccion,
                $curso->Grupo,
                $curso->Semestre,
                $curso->Sede,
                $curso->Semestre,
                $request->get('grupo')['Trabajador']
            ));


            $existeCruze = false;
            if ($request->get('grupo')['Trabajador'] != $curso->Trabajador) {
                $existeCruze = $cruzeHorario->cantidad > 0;
            }
            if ($existeCruze) {
                return response([
                    'mensaje' => 'El docente tiene cruces de horarios'
                ], 403);
            }
            $datos['Trabajador'] = $datos['Trabajador'] ? $datos['Trabajador'] : null;

            $docente = Trabajador::find($request->get('grupo')['Trabajador']);
            /*

            if (in_array($docente->DepartamentoAcademico, ['56', '57', '68'])) {
                $dicto_ciclo_pasado = CursoProgramado::where('Escuela', $curso->Escuela)
                    ->where('Curricula', $curso->Curricula)->where('Curso', $curso->Curso)
                    ->where('TrabajadorTeoria', $request->get('seccion')['TrabajadorTeoria'])
                    ->where('Semestre', '2019-2')
                    ->first();
                $dicto_ciclo_pasado = $dicto_ciclo_pasado ? true : false;

                if ($dicto_ciclo_pasado) {
                    return response([
                        'mensaje' => 'El docente dictó este curso el semestre pasado. Art.5.2.6 Directiva 2020-0'
                    ], 401);
                }
            }
*/
            $docente = $docente ? encode($docente->NombreCompleto) : '-- Sin asignacion --';

            $curso->update($datos);

            CargaModificada::create([
                'curso_programado_id' => $curso->CursoProgramadoGrupo,
                'curso_programado_type' => 'App\CursoProgramadoGrupo',
                'docente' => $datos_originales['trabajador'],
                'seccion' => $datos_originales['seccion'],
                'grupo' => $datos_originales['grupo'],
                'tipo' => null,
                'docente_acta' => null,
                'docente_nuevo' => $datos['Trabajador'],
                'seccion_nuevo' => $datos['Seccion'],
                'grupo_nuevo' => $datos['Grupo'],
                'tipo_nuevo' =>  null,
                'modificador_type' =>  get_class(user()),
                'modificador_id' =>  user()->getId(),
                'docente_acta_nuevo' => null
            ]);


            $curso->Nombredocente = $docente;
            return response([
                'grupo' => $curso
            ], 200);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($departamento, $id, Request $request)
    {


        if ($request->get('tipo') == 'T') {

            $curso = CursoProgramado::findOrFail($id);

            if (!user()->administrador()) {
                if (!$curso->modificable) {
                    return response([
                        'mensaje' => 'No puede eliminar o modificar la carga ya programada'
                    ], 403);
                }
            }

            if (user()->id == 49) {
                // Rendimiento::where('Curso', $curso->Curso)->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                //     ->where('Seccion', $curso->Seccion)->where('Semestre', $curso->Semestre)->where('Sede', '01')->delete();
            }
            /*    Rendimiento::where('Curso', $curso->Curso)->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                    ->where('Seccion', $curso->Seccion)->where('Semestre', $curso->Semestre)->where('Sede', '01')->delete();
            */
            $horarios = CargaLectiva::where('Curso', $curso->Curso)->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                ->where('Seccion', $curso->Seccion)->where('Semestre', $curso->Semestre);

            foreach ($horarios->get() as $horario) {
                CargaLectivaEliminada::persist($horario);
            }
            $horarios->delete();

            $grupos = CursoProgramadoGrupo::where('Semestre', $curso->Semestre)->where('Curso', $curso->Curso)
                ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                ->where('Seccion', $curso->Seccion);

            foreach ($grupos->get() as $grupo) {
                CursoProgramadoGrupoEliminado::persist($grupo);
            }
            $grupos->delete();

            CursoProgramadoEliminado::persist($curso);
            $curso->delete();
            return response([
                'msg' => 'La seccion fue eliminada'
            ], 200);
        }
        if ($request->get('tipo') == 'P') {
            $curso = CursoProgramadoGrupo::findOrFail($id);

            if (!user()->administrador()) {
                if (!$curso->modificable) {
                    return response([
                        'mensaje' => 'No puede eliminar o modificar la carga ya programada'
                    ], 403);
                }
            }
            /*      Rendimiento::where('Curso', $curso->Curso)->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                      ->where('Seccion', $curso->Seccion)->where('Grupo', $curso->Grupo)->where('Semestre', $curso->Semestre)->where('Sede', '01')->delete();
      */
            $horarios = CargaLectiva::where('Curso', $curso->Curso)->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                ->where('Seccion', $curso->Seccion)->where('Grupo', $curso->Grupo)->where('Semestre', $curso->Semestre);

            foreach ($horarios->get() as $horario) {
                CargaLectivaEliminada::persist($horario);
            }
            $horarios->delete();

            CursoProgramadoGrupoEliminado::persist($curso);
            $curso->delete();
            return response([
                'msg' => 'El grupo fue eliminado'
            ], 200);
        }
    }

    /**
     * @param $departamento
     * @param $semestre
     * @return mixed
     */
    private function fetchCursos($departamento, $semestre)
    {
        if (user()->esJefeLaboratorio()) {
            $laboratorio = $this->asignarVariable('laboratorio', user()->laboratorios()->first() ? user()->laboratorios()->first()->id : 0, request());
            $cursos = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_obtener_carga_laboratorio ?,?,?', [
                $departamento->id, $semestre, $laboratorio
            ]));
        } else {
            $cursos = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_obtener_carga_solicitada ?,?', [$departamento->id, $semestre]));
        }

        $cursos->map(function ($curso) use ($semestre) {
            $curso->Nombre = encode($curso->Nombre);
            $curso->nombre_escuela = encode($curso->nombre_escuela);
            $curso->abreviatura_escuela = encode($curso->abreviatura_escuela);
            // $curso->justificacion_no_presencial = encode($curso->justificacion_no_presencial);
            $curso->pre_matriculados = (int)$curso->pre_matriculados;
            $curso->ingresantes = (int)$curso->ingresantes;
            $curso->prediccion_matriculados = (int)$curso->prediccion_matriculados;
            $curso->pre_matriculados_con_pago = (int)$curso->pre_matriculados_con_pago;
            $curso->critico = $curso->critico_boolean == 1;

            $curso->secciones = CursoProgramado::select(
                'Sede',
                'Escuela',
                'CursoProgramado',
                'Curricula',
                'Curso',
                'Seccion',
                'Semestre',
                'Trabajador',
                'TrabajadorTeoria',
                'Nombredocente',
                'tipo',
                'Capacidad',
                'modificable',
                'programador_id'
            )->where('Semestre', $semestre)->where('Curso', $curso->Curso)
                ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                ->get();
            $curso->secciones->transform(function ($seccion) use ($curso, $semestre) {
                if (user()->administrador()) {
                    $seccion->modificable = true;
                }
                $grupos = CursoProgramadoGrupo::where('Semestre', $semestre)->where('Curso', $curso->Curso)
                    ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                    ->where('Seccion', $seccion->Seccion)
                    ->get();
                $grupos->transform(function ($grupo) {
                    $trabajador = Trabajador::find($grupo->Trabajador);
                    if (user()->administrador()) {
                        $grupo->modificable = true;
                    }
                    $grupo->Nombredocente = $trabajador ? encode($trabajador->NombreCompleto) : '---';
                    return $grupo;
                });
                $seccion->grupos = $grupos;
                $seccion->nombre_docente = encode($seccion->Nombredocente);
                //      $seccion->Nombredocente = encode($seccion->Nombredocente);

                return $seccion;
            });
            return $curso;
        });
        if (user()->administrador()) {
            //  dd($cursos->first());
        }
        return $cursos;
    }


    /**
     * @param $departamento
     */
    private function fetchDocentes($departamento)
    {
        // $docentes = $departamento->trabajadores()->select('Trabajador', 'NombreCompleto')->get();

        $docentes_semestre = DB::connection('sqlsrv')->table('sga.semestre_trabajador')->select('trabajador_id')
            ->where('semestre_id', semestre_adelanto())->pluck('trabajador_id');

        $docentes = $departamento->trabajadores()->select('Trabajador', 'NombreCompleto')
        ->where('DepartamentoAcademico', '!=', '00')
        ->where('DepartamentoAcademico', '!=', '69')
        ->whereIn('id', $docentes_semestre)->get();
        /*
         $docentes = $departamento->trabajadores()->select('Trabajador', 'NombreCompleto')->where(function ($q){
            return $q->where('Condicion', '01')->orWhere('ApellidoPaterno', 'CONTRATO');
        })->get();
        */
        /*->whereNotIn('Categoria', ['04','05'])->where('NombreCompleto','NOT LIKE','%CONTRA%')*/

        if (user()->administrador()) {
            $docentes = Trabajador::select('Trabajador', 'NombreCompleto')->where('DepartamentoAcademico', '!=', '00')
            ->where('DepartamentoAcademico', '!=', '69')->get();
        }
        
        $docentes->map(function ($docente) {
            return $docente->NombreCompleto = encode($docente->NombreCompleto);
        });

        return $docentes;
    }

    /**
     * @param $seccion
     * @param $sede
     * @param $curso
     * @param $semestre
     * @return \Illuminate\Contracts\Routing\ResponseFactory|\Symfony\Component\HttpFoundation\Response
     */
    private function guardarSeccion($seccion, $sede, $curso, $semestre)
    {
        $docente = Trabajador::find($seccion->TrabajadorTeoria);

        $docente = $docente ? encode($docente->NombreCompleto) : '-- Sin asignacion --';
        $datos_seccion = [
            'Sede' => $sede, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Seccion' => $seccion->Seccion,
            'Semestre' => $semestre, 'Trabajador' => $seccion->Trabajador ? $seccion->Trabajador : null, 'TrabajadorTeoria' => $seccion->TrabajadorTeoria ? $seccion->TrabajadorTeoria : null,
            'Nombredocente' => $docente, 'tipo' => 'N', 'Capacidad' => $seccion->Capacidad, 'Curso' => $curso->Curso, 'modificable' => 1, 'programador_id' => user()->getId()
        ];

        $seccion_creada = CursoProgramado::create($datos_seccion);
        $datos_grupo = [
            'Sede' => $seccion_creada->Sede, 'Escuela' => $seccion_creada->Escuela, 'Curricula' => $seccion_creada->Curricula,
            'Seccion' => $seccion_creada->Seccion, 'Semestre' => $seccion_creada->Semestre, 'Trabajador' => $seccion_creada->TrabajadorTeoria,
            'Capacidad' => $seccion->Capacidad, 'Curso' => $seccion_creada->Curso, 'Grupo' => '1', 'modificable' => 1, 'programador_id' => user()->getId()
        ];

        $grupo = CursoProgramadoGrupo::create($datos_grupo);
        $grupo->Nombredocente = $docente;
        $seccion_creada->grupos = collect([$grupo]);
        $seccion_creada->nombre_docente = $docente;
        return response([
            'seccion' => $seccion_creada
        ], 200);
    }

    private function guardarGrupo($seccion, $sede, $curso, $semestre)
    {
        $docente = Trabajador::find($seccion->Trabajador);
        $docente = $docente ? encode($docente->NombreCompleto) : '-- Sin asignacion --';

        $datos_grupo = [
            'Sede' => $sede, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Seccion' => $seccion->Seccion,
            'Semestre' => $semestre, 'Trabajador' => $seccion->Trabajador ? $seccion->Trabajador : null, 'Grupo' => $seccion->Grupo,
            'Capacidad' => $seccion->Capacidad, 'Curso' => $curso->Curso, 'modificable' => 1, 'programador_id' => user()->getId()
        ];

        $grupo = CursoProgramadoGrupo::create($datos_grupo);
        $grupo->Nombredocente = $docente;
        return response([
            'grupo' => $grupo
        ], 200);
    }
}
