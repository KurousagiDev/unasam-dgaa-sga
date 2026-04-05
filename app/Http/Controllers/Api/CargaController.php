<?php

namespace App\Http\Controllers\Api;

use App\CargaLectiva;
use App\CargaLectivaEliminada;
use App\Curso;
use App\CursoProgramado;
use App\CursoProgramadoEliminado;
use App\CursoProgramadoGrupo;
use App\CursoProgramadoGrupoEliminado;
use App\DepartamentoAcademico;
use App\Rendimiento;
use App\Trabajador;
use DB;

use App\Traits\AsignaVariables;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Audit\CargaModificada;
use App\Horario;
use Illuminate\Http\Request;

class CargaController extends Controller
{
    use AsignaVariables;

    public function __construct()
    {
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento, Request $request)
    {
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($departamento, Request $request)
    {
        
        $departamento = DepartamentoAcademico::findOrFail($departamento);

        $this->authorizeForUser(user(), 'registrar_carga', [$departamento]);

        $semestre = $this->asignarVariable('semestre', config('settings.semestre'), $request);

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_carga_create ?,?', [$departamento->id, $semestre]);
        $cursos = $this->procesaCursos($cursos);
        $docentes = $this->fetchDocentes($departamento);

        return response([
            'docentes' => $docentes,
            'cursos' => $cursos
        ], 200);
    }

    private function fetchDocentes($departamento)
    {
        $docentes_semestre = DB::connection('sqlsrv')->table('sga.semestre_trabajador')->select('trabajador_id')->where('semestre_id', semestre_adelanto())->pluck('trabajador_id');

        $docentes = $departamento->trabajadores()->select('Trabajador', 'NombreCompleto')->whereIn('id', $docentes_semestre)->where('DepartamentoAcademico', '!=', '00')
        ->where('DepartamentoAcademico', '!=', '69')->orderBy('NombreCompleto', 'ASC')->get();

        if (user()->administrador()) {
            $docentes = Trabajador::select('Trabajador', 'NombreCompleto')->where('DepartamentoAcademico', '!=', '00')
            ->where('DepartamentoAcademico', '!=', '69')->orderBy('NombreCompleto', 'ASC')->get();
        }

        return $docentes;
    }

    private function procesaCursos($cursos)
    {
        $cursos_procesados = $this->convierteConsultaAObjeto($cursos);
        $cursos_procesados = $cursos_procesados->groupBy('curso_id');


        $cursos_procesados->transform(function ($c, $key) {
            $c = $c->groupBy('seccion.curso_programado_id');
            return $c;
        });
        $cursos_final = collect();
        foreach ($cursos_procesados as $secciones) {
            $secciones_final = collect();
            foreach ($secciones as $grupos) {
                $grupos_final = collect();
                foreach ($grupos as $grupo) {
                    $grupos_final->push($grupo->grupo);
                }
                $seccion_agregar = $grupos->first()->seccion;
                $seccion_agregar->grupos = $grupos_final;
                $secciones_final->push(
                    $seccion_agregar //+ ['grupos' => $grupos_final]
                );
            }

            $curso_agregar = $secciones->first()->first()->curso;
            $curso_agregar->secciones = $secciones_final;

            $cursos_final->push(
                $curso_agregar //+ ['secciones' => $secciones_final]
            );
        }
        return $cursos_final;
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param Request|\Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store($departamento, Request $request)
    {

        $departamento = DepartamentoAcademico::findOrFail($departamento);

        $this->authorizeForUser(user(), 'registrar_carga', [$departamento]);

        $tipo = $this->asignarVariable('tipo', 'T', $request);
        $curso = Curso::where('id', $request->get('curso_id'))->firstOrFail();
        list($semestre, $sede) = $this->recolectarParametros($request);

        if ($tipo === 'T') {
            $curso_creado_id = $this->guardarSeccion($curso, (object)$request->get('datos'), $sede, $semestre);
            $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_carga_edit ?,?', [$curso_creado_id, $semestre]);
            return json_encode($this->procesaCursos($cursos)->first());
        }
        if ($tipo === 'P') {
            $curso_creado_id = $this->guardarGrupo($curso, (object)$request->get('datos'), $sede, $semestre);
            $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_carga_edit ?,?', [$curso_creado_id, $semestre]);
            return json_encode($this->procesaCursos($cursos)->first());
        }

        return response('No se seleccionó un tipo', 403);
    }

    private function guardarSeccion($curso, $datos, $sede, $semestre)
    {
        $docente = Trabajador::find($datos->TrabajadorTeoria);

        $docente = $docente ? encode($docente->NombreCompleto) : '-- Sin asignación --';

        $seccion = CursoProgramado::create([
            'Sede' => $sede, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Seccion' => $datos->Seccion,
            'Semestre' => $semestre, 'Trabajador' => $datos->Trabajador ? $datos->Trabajador : null, 'TrabajadorTeoria' => $datos->TrabajadorTeoria ? $datos->TrabajadorTeoria : null,
            'Nombredocente' => $docente, 'tipo' => 'N', 'Capacidad' => $datos->Capacidad, 'Curso' => $curso->Curso, 'modificable' => 1, 'programador_id' => user()->getId(), 'ip' => request()->ip()
        ]);

        $grupo = CursoProgramadoGrupo::create([
            'Sede' => $seccion->Sede, 'Escuela' => $seccion->Escuela, 'Curricula' => $seccion->Curricula,
            'Seccion' => $seccion->Seccion, 'Semestre' => $seccion->Semestre, 'Trabajador' => $seccion->TrabajadorTeoria,
            'Capacidad' => $datos->Capacidad, 'Curso' => $seccion->Curso, 'Grupo' => 1, 'modificable' => 1, 'programador_id' => user()->getId(), 'ip' => request()->ip()
        ]);

        return $curso->id;
    }

    private function guardarGrupo($curso, $datos, $sede, $semestre)
    {
        $docente = Trabajador::find($datos->Trabajador);
        $docente = $docente ? $docente->NombreCompleto : '-- Sin asignación --';

        $grupo = CursoProgramadoGrupo::create([
            'Sede' => $sede, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Seccion' => $datos->Seccion,
            'Semestre' => $semestre, 'Trabajador' => $datos->Trabajador ? $datos->Trabajador : null, 'Grupo' => $datos->Grupo,
            'Capacidad' => $datos->Capacidad, 'Curso' => $curso->Curso, 'modificable' => 1, 'programador_id' => user()->getId(), 'ip' => request()->ip()
        ]);

        return $curso->id;
    }


    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($departamento, $id, Request $request)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($carga, Request $request)
    {
        $tipo = $this->asignarVariable('tipo', 'T', $request);

        if ($tipo === 'T') {
            $carga = CursoProgramado::findOrFail($carga);
            $this->authorizeForUser(user(), 'registrar_carga', [$carga->datoscurso->departamento, $carga->Semestre]);

            $secciones = [1, 2, 3, 4, 5, 6, 7, 8, 9];
            $carga->Dirigido = $carga->CuentaCarga != '1';
            return response([
                'seccion' => $carga,
                'secciones' => $secciones
            ], 200);
        }
        if ($tipo === 'P') {
            $carga = CursoProgramadoGrupo::findOrFail($carga);
            $this->authorizeForUser(user(), 'registrar_carga', [$carga->datoscurso->departamento, $carga->Semestre]);

            $grupos = [1, 2, 3, 4, 5, 6, 7, 8, 9];
            return response([
                'grupo' => $carga,
                'grupos' => $grupos
            ], 200);
        }
        return response([
            'message' => 'Actualize la página'
        ], 403);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update($carga, Request $request)
    {
        $tipo = $this->asignarVariable('tipo', 'T', $request);
        list($semestre, $sede) = $this->recolectarParametros($request);

        if ($tipo === 'T') {
            $carga = CursoProgramado::findOrFail($carga);
            $this->authorizeForUser(user(), 'registrar_carga', [$carga->datoscurso->departamento, $carga->Semestre]);

            $datos_originales = [
                'trabajador' => $carga->Trabajador,
                'trabajador_teoria' => $carga->TrabajadorTeoria,
                'seccion' => $carga->Seccion,
                'grupo' => $carga->Grupo,
                'tipo' => $carga->tipo
            ];

            $datos = $request->get('datos');

            $horarios_docente = CargaLectiva::where('Sede', $sede)->where('Semestre', $semestre)->where('Trabajador', $datos['TrabajadorTeoria'])->get();
            $cruces = CargaLectiva::where('Sede', $sede)->where('Semestre', $semestre)->where('Escuela', $carga->Escuela)
                ->where('Curricula', $carga->Curricula)->where('Curso', $carga->Curso)->where('Seccion', $carga->Seccion)
                ->whereIn('Horario', $horarios_docente->pluck('Horario')->toArray())->where('TipoHora', 'T')
                ->get();

            if ($cruces->count() > 0 && $datos['TrabajadorTeoria'] != $carga->TrabajadorTeoria) {
                $cruces = Horario::select(DB::raw("CONCAT(Dia, ': ', FORMAT(HoraIni, 'hh:mm tt'), ' -> ',FORMAT(HoraFin, 'hh:mm tt')) as descripcion"))->whereIn('Horario', $cruces->pluck('Horario')->toArray())->get();
                return response([
                    'mensaje' => 'El docente tiene cruces de horarios. ' . implode(', ', $cruces->pluck('descripcion')->toArray())
                ], 403);
            }

            $docente = Trabajador::find($datos['TrabajadorTeoria']);
            $docente = $docente ? $docente->NombreCompleto : '-- Sin asignacion --';

            $datos['Nombredocente'] = $docente;
            $datos['TrabajadorTeoria'] = $datos['TrabajadorTeoria'] ? $datos['TrabajadorTeoria'] : null;
            $datos['Trabajador'] = $datos['Trabajador'] ? $datos['Trabajador'] : null;
            $datos['CuentaCarga'] = $datos['Dirigido'] ? '0' : '1';
            $datos['device'] = $request->cookie('laravel_device_new') ?: 'Not set';
            $carga->update($datos);

            CargaModificada::create([
                'curso_programado_id' => $carga->CursoProgramado,
                'curso_programado_type' => 'App\CursoProgramado',
                'docente' => $datos_originales['trabajador_teoria'],
                'seccion' => $datos_originales['seccion'],
                'grupo' => null,
                'tipo' => $datos_originales['tipo'],
                'docente_acta' => $datos_originales['trabajador'],
                'docente_nuevo' => $datos['TrabajadorTeoria'],
                'seccion_nuevo' => $datos['Seccion'],
                'grupo_nuevo' => null,
                'tipo_nuevo' =>  $carga->tipo,
                'modificador_type' =>  get_class(user()),
                'modificador_id' =>  user()->getId(),
                'docente_acta_nuevo' => $datos['Trabajador'],
                'ip' => request()->ip()
            ]);
            $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_carga_edit ?,?', [$carga->datoscurso->id, $semestre]);
            return json_encode($this->procesaCursos($cursos)->first());
        }
        if ($tipo === 'P') {
            $carga = CursoProgramadoGrupo::findOrFail($carga);
            $this->authorizeForUser(user(), 'registrar_carga', [$carga->datoscurso->departamento, $carga->Semestre]);

            $datos_originales = [
                'trabajador' => $carga->Trabajador,
                'seccion' => $carga->Seccion,
                'grupo' => $carga->Grupo,
                'tipo' => $carga->tipo
            ];

            $datos = $request->get('datos');

            $horarios_docente = CargaLectiva::where('Sede', $sede)->where('Semestre', $semestre)->where('Trabajador', $datos['Trabajador'])->get();
            $cruces = CargaLectiva::where('Sede', $sede)->where('Semestre', $semestre)->where('Escuela', $carga->Escuela)
                ->where('Curricula', $carga->Curricula)->where('Curso', $carga->Curso)->where('Seccion', $carga->Seccion)->where('Grupo', $carga->Grupo)
                ->whereIn('Horario', $horarios_docente->pluck('Horario')->toArray())->where('TipoHora', 'P')
                ->get();

            if ($cruces->count() > 0 && $datos['Trabajador'] != $carga->Trabajador) {
                $cruces = Horario::select(DB::raw("CONCAT(Dia, ': ', FORMAT(HoraIni, 'hh:mm tt'), ' -> ',FORMAT(HoraFin, 'hh:mm tt')) as descripcion"))->whereIn('Horario', $cruces->pluck('Horario')->toArray())->get();
                return response([
                    'mensaje' => 'El docente tiene cruces de horarios. ' . implode(', ', $cruces->pluck('descripcion')->toArray())
                ], 403);
            }


            $datos['Trabajador'] = $datos['Trabajador'] ? $datos['Trabajador'] : null;
            $carga->update($datos);

            CargaModificada::create([
                'curso_programado_id' => $carga->CursoProgramadoGrupo,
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
                'docente_acta_nuevo' => null,
                'ip' => request()->ip()
            ]);

            $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_carga_edit ?,?', [$carga->datoscurso->id, $semestre]);
            return json_encode($this->procesaCursos($cursos)->first());
        }
        return response([
            'message' => 'Actualize la página'
        ], 403);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($carga, Request $request)
    {
        if ($request->get('tipo') == 'T') {

            $carga = CursoProgramado::findOrFail($carga);
            $this->authorizeForUser(user(), 'registrar_carga', [$carga->datoscurso->departamento, $carga->Semestre]);

            $horarios = CargaLectiva::where('Curso', $carga->Curso)->where('Escuela', $carga->Escuela)->where('Curricula', $carga->Curricula)
                ->where('Seccion', $carga->Seccion)->where('Semestre', $carga->Semestre);

            foreach ($horarios->get() as $horario) {
                CargaLectivaEliminada::persist($horario);
            }
            $horarios->delete();

            $grupos = CursoProgramadoGrupo::where('Semestre', $carga->Semestre)->where('Curso', $carga->Curso)
                ->where('Escuela', $carga->Escuela)->where('Curricula', $carga->Curricula)
                ->where('Seccion', $carga->Seccion);

            foreach ($grupos->get() as $grupo) {
                CursoProgramadoGrupoEliminado::persist($grupo);
            }
            $grupos->delete();

            CursoProgramadoEliminado::persist($carga);
            $carga->delete();
            return response([
                'msg' => 'La seccion fue eliminada.'
            ], 200);
        }
        if ($request->get('tipo') == 'P') {
            $carga = CursoProgramadoGrupo::findOrFail($carga);
            $this->authorizeForUser(user(), 'registrar_carga', [$carga->datoscurso->departamento, $carga->Semestre]);

            $horarios = CargaLectiva::where('Curso', $carga->Curso)->where('Escuela', $carga->Escuela)->where('Curricula', $carga->Curricula)
                ->where('Seccion', $carga->Seccion)->where('Grupo', $carga->Grupo)->where('Semestre', $carga->Semestre);

            foreach ($horarios->get() as $horario) {
                CargaLectivaEliminada::persist($horario);
            }
            $horarios->delete();

            CursoProgramadoGrupoEliminado::persist($carga);
            $carga->delete();
            return response([
                'msg' => 'El grupo fue eliminado.'
            ], 200);
        }
    }


    public function integrar($carga)
    {
        $carga = CursoProgramado::findorFail($carga);

        if ($carga->tipo === 'H') {
            return response([
                'message' => 'No se puede integrar un curso hijo.'
            ], 403);
        }
        $integrados = DB::connection('sqlsrv')->select('EXEC sga.kw_carga_integrar_create ?', [$carga->CursoProgramado]);
        $integrados = $this->convierteConsultaAObjeto($integrados);
        $carga->alumnos_count = $integrados->sum('alumnos_count');

        return compact('integrados', 'carga');
    }

    public function listarEscuelas($carga, Request $request)
    {
        $carga = CursoProgramado::findorFail($carga);
        $para_integrar = DB::connection('sqlsrv')->select("exec spIT_CAMostrarCursosProgramadosGeneralNuevo_especial ?,?,?,?", [
            $carga->Sede, $request->get('escuela'),
            $carga->Escuela . $carga->Curricula . $carga->Curso,
            $carga->Semestre
        ]);
        array_map(function ($curso) {
            $curso->nombre = encode($curso->nombre);
            $curso->nombredocente = encode($curso->nombredocente);
            $curso->mascara = encode($curso->mascara);
        }, $para_integrar);
        return compact('para_integrar');
    }

    public function guardarIntegracion($carga, Request $request)
    {
        $carga = CursoProgramado::findorFail($carga);
        $curso = (object)$request->get('curso');
        $respuesta = DB::connection('sqlsrv')->selectOne(
            "exec spIT_CAIntegrarCursosNuevisimo ?,?,?,?,?,?,?,?,?,?,?",
            array(
                $carga->Sede, $carga->Escuela,
                $carga->Curricula, $carga->Curso,
                $carga->Semestre, $carga->Seccion,
                $curso->escuela, $curso->curricula, $curso->curso, $carga->Semestre, $curso->seccion
            )
        );

        $mensaje = $respuesta->mensaje;

        return compact('mensaje');
    }

    public function eliminarIntegracion($integracion, Request $request)
    {
        DB::connection('sqlsrv')->statement("EXEC spIT_CACursoIntegradoEliminarNuevo ?", array($integracion));
    }
}
