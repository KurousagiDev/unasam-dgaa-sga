<?php

namespace App\Http\Controllers\Api\Escuela;

use App\CargaLectiva;
use App\Curso;
use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\DepartamentoAcademico;
use App\Escuela;
use App\Rendimiento;
use App\Trabajador;
use DB;

use App\Http\Requests\EscuelaRequest as Request;
use App\Traits\AsignaVariables;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CargaController extends Controller
{
    use AsignaVariables;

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
            $docente->nombre = utf8_encode($docente->nombre);
            $docente->categoria = utf8_encode($docente->categoria);
            $docente->cargo = utf8_encode($docente->cargo);
            $docente->condicion = utf8_encode($docente->condicion);
            $docente->dedicacion = utf8_encode($docente->dedicacion);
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
    public function create($escuela, Request $request)
    {
        $escuela = Escuela::findOrFail($escuela);
        $semestre = $this->asignarVariable('semestre', config('settings.semestre'), $request);

        $docentes = $this->fetchDocentes($escuela);
        $cursos = $this->fetchCursos($escuela, $semestre);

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
        /*  if (!user()->administrador()) {
              return response([
                  'mensaje' => 'La programación de carga ha terminado'
              ], 403);
          }
  */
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
        /*if (!user()->administrador()) {
            return response([
                'mensaje' => 'La programación de carga ha terminado'
            ], 403);
        }
*/
        if ($request->get('tipo') == 'T') {

            $curso = CursoProgramado::findOrFail($id);
            if ($curso->datoscurso->DepartamentoAcademico == '57' && !user()->departamentos->contains('id', '57')) {
                return abort(403);
            }
            if (!user()->administrador()) {
                if (CursoProgramado::where('semestre', $curso->Semestre)->where('TrabajadorTeoria', $request->get('seccion')['TrabajadorTeoria'])->count() >= 2) {
                    abort(403);
                }
            }
            $datos = $request->get('seccion');

            $cruzeHorario = DB::connection('sqlsrv')->selectOne("SELECT COUNT(c.Semestre) AS cantidad FROM cargalectivazet c WHERE c.sede=? AND c.escuela=? AND c.curricula=?
                    AND c.curso=? AND c.seccion=? AND c.semestre=? AND c.tipohora='T' AND c.horario in
                    (SELECT horario FROM cargalectivazet WHERE sede=? AND semestre=?
                    AND Trabajador=?)", array($curso->Sede,
                $curso->Escuela,
                $curso->Curricula,
                $curso->Curso,
                $curso->Seccion,
                $curso->Semestre,
                $curso->Sede,
                $curso->Semestre,
                $request->get('seccion')['TrabajadorTeoria']));

            $existeCruze = $cruzeHorario->cantidad > 0;

            if ($existeCruze) {

                return response([
                    'mensaje' => 'El docente tiene cruces de horarios'
                ], 403);
            }

            $docente = Trabajador::find($request->get('seccion')['TrabajadorTeoria']);
            $docente = $docente ? utf8_encode($docente->NombreCompleto) : '-- Sin asignacion --';

            $datos['Nombredocente'] = $docente;
            $datos['TrabajadorTeoria'] = $datos['TrabajadorTeoria'] ? $datos['TrabajadorTeoria'] : null;
            $datos['Trabajador'] = $datos['Trabajador'] ? $datos['Trabajador'] : null;

            $curso->update($datos);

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
            $datos = $request->get('grupo');
            if ($curso->datoscurso->DepartamentoAcademico == '57' && !user()->departamentos->contains('id', '57')) {
                return abort(403);
            }
            $cruzeHorario = DB::connection('sqlsrv')->selectOne("SELECT COUNT(c.Semestre) AS cantidad FROM cargalectivazet c WHERE c.sede=? AND c.escuela=? AND c.curricula=?
                    AND c.curso=? AND c.seccion=? AND C.Grupo = ? AND c.semestre=? AND c.tipohora='P' AND c.horario in
                    (SELECT horario FROM cargalectivazet WHERE sede=? AND semestre=?
                    AND Trabajador=?)", array($curso->Sede,
                $curso->Escuela,
                $curso->Curricula,
                $curso->Curso,
                $curso->Seccion,
                $curso->Grupo,
                $curso->Semestre,
                $curso->Sede,
                $curso->Semestre,
                $request->get('grupo')['Trabajador']));

            $existeCruze = $cruzeHorario->cantidad > 0;

            if ($existeCruze) {
                return response([
                    'mensaje' => 'El docente tiene cruces de horarios'
                ], 403);
            }
            $datos['Trabajador'] = $datos['Trabajador'] ? $datos['Trabajador'] : null;

            $curso->update($datos);
            $docente = Trabajador::find($request->get('grupo')['Trabajador']);
            $docente = $docente ? utf8_encode($docente->NombreCompleto) : '-- Sin asignacion --';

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
        /*  if (!user()->administrador()) {
              return response([
                  'mensaje' => 'La programación de carga ha terminado'
              ], 403);
        } */

        if ($request->get('tipo') == 'T') {
            $curso = CursoProgramado::findOrFail($id);
            if ($curso->datoscurso->DepartamentoAcademico == '57' && !user()->departamentos->contains('id', '57')) {
                return abort(403);
            }
            /*   Rendimiento::where('Curso', $curso->Curso)->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                   ->where('Seccion', $curso->Seccion)->where('Semestre', $curso->Semestre)->where('Sede', '01')->delete();
   */
            CargaLectiva::where('Curso', $curso->Curso)->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                ->where('Seccion', $curso->Seccion)->where('Semestre', $curso->Semestre)->delete();

            $grupos = CursoProgramadoGrupo::where('Semestre', $curso->Semestre)->where('Curso', $curso->Curso)
                ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                ->where('Seccion', $curso->Seccion)
                ->delete();
            $curso->delete();
            return response([
                'msg' => 'La seccion fue eliminada'
            ], 200);
        }
        if ($request->get('tipo') == 'P') {
            $curso = CursoProgramadoGrupo::findOrFail($id);
            /*         Rendimiento::where('Curso', $curso->Curso)->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                         ->where('Seccion', $curso->Seccion)->where('Grupo', $curso->Grupo)->where('Semestre', $curso->Semestre)->where('Sede', '01')->delete();
         */
            CargaLectiva::where('Curso', $curso->Curso)->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                ->where('Seccion', $curso->Seccion)->where('Grupo', $curso->Grupo)->where('Semestre', $curso->Semestre)->delete();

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
    private function fetchCursos($escuela, $semestre)
    {
        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_escuela_obtener_carga ?,?', [$escuela->escuela_id, $semestre]));
        $cursos->map(function ($curso) use ($semestre) {
            $curso->Nombre = utf8_encode($curso->Nombre);
            $curso->nombre_escuela = utf8_encode($curso->nombre_escuela);
            $curso->abreviatura_escuela = utf8_encode($curso->abreviatura_escuela);

            $curso->secciones = CursoProgramado::where('Semestre', $semestre)->where('Curso', $curso->Curso)
                ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                ->get();
            $curso->secciones->transform(function ($seccion) use ($curso, $semestre) {
                $grupos = CursoProgramadoGrupo::where('Semestre', $semestre)->where('Curso', $curso->Curso)
                    ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                    ->where('Seccion', $seccion->Seccion)
                    ->get();
                $grupos->transform(function ($grupo) {
                    $trabajador = Trabajador::find($grupo->Trabajador);
                    $grupo->Nombredocente = $trabajador ? utf8_encode($trabajador->NombreCompleto) : '---';
                    return $grupo;
                });
                $seccion->grupos = $grupos;
                $seccion->nombre_docente = utf8_encode($seccion->Nombredocente);
                //      $seccion->Nombredocente = utf8_encode($seccion->Nombredocente);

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
    private function fetchDocentes($escuela)
    {
        //  $docentes = DepartamentoAcademico::find(52)->trabajadores()->select('Trabajador', 'NombreCompleto')->get();
        $docentes = Trabajador::select('Trabajador', 'NombreCompleto')->where('Condicion', '01')->orWhere('contratado_ro', 1)->get();
        $docentes->map(function ($docente) {
            return $docente->NombreCompleto = utf8_encode($docente->NombreCompleto);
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
        if (CursoProgramado::where('semestre', $semestre)->where('TrabajadorTeoria', $seccion->TrabajadorTeoria)->count() >= 2) {
            abort(403);
        }
        $curso_a_crear = Curso::where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
            ->where('Curso', $curso->Curso)->first();
        if ($curso_a_crear->DepartamentoAcademico == '57' && !user()->departamentos->contains('id', '57')) {
            return abort(403);
        }
        $docente = Trabajador::find($seccion->TrabajadorTeoria);

        $docente = $docente ? utf8_encode($docente->NombreCompleto) : '-- Sin asignacion --';
        $datos_seccion = [
            'Sede' => $sede, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Seccion' => $seccion->Seccion,
            'Semestre' => $semestre, 'Trabajador' => $seccion->Trabajador ? $seccion->Trabajador : null, 'TrabajadorTeoria' => $seccion->TrabajadorTeoria ? $seccion->TrabajadorTeoria : null,
            'Nombredocente' => $docente, 'tipo' => 'N', 'Capacidad' => $seccion->Capacidad, 'Curso' => $curso->Curso
        ];

        $seccion_creada = CursoProgramado::create($datos_seccion);
        $datos_grupo = [
            'Sede' => $seccion_creada->Sede, 'Escuela' => $seccion_creada->Escuela, 'Curricula' => $seccion_creada->Curricula,
            'Seccion' => $seccion_creada->Seccion, 'Semestre' => $seccion_creada->Semestre, 'Trabajador' => $seccion_creada->TrabajadorTeoria,
            'Capacidad' => $seccion->Capacidad, 'Curso' => $seccion_creada->Curso, 'Grupo' => '1'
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
        $docente = $docente ? utf8_encode($docente->NombreCompleto) : '-- Sin asignacion --';
        $curso_a_crear = Curso::where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
            ->where('Curso', $curso->Curso)->first();
        if ($curso_a_crear->DepartamentoAcademico == '57' && !user()->departamentos->contains('id', '57')) {
            return abort(403);
        }
        $datos_grupo = [
            'Sede' => $sede, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Seccion' => $seccion->Seccion,
            'Semestre' => $semestre, 'Trabajador' => $seccion->Trabajador ? $seccion->Trabajador : null, 'Grupo' => $seccion->Grupo,
            'Capacidad' => $seccion->Capacidad, 'Curso' => $curso->Curso
        ];

        $grupo = CursoProgramadoGrupo::create($datos_grupo);
        $grupo->Nombredocente = $docente;
        return response([
            'grupo' => $grupo
        ], 200);
    }
}