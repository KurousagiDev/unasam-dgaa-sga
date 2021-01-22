<?php

namespace App\Http\Controllers\Nivelacion\Alumnos;

use App\Alumno;
use App\Boleta;
use App\Ciclo;
use App\Fundado;
use App\Http\Requests\MatriculaRequest;
use App\Matricula;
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
        return view('pages.alumno.matricula.index', compact('semestres', 'alumno', 'ciclos'));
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

        if (guard() == 'alumno') {
             return redirect(route('alumno.matricula.index', $alumno));
        }
        if (user()->esConsultas()) {
            abort(403);
        }
        if (!$alumno->estado->puede_matricularse) {
            $razon = DB::connection('sqlsrv')->table('sga.estados')->where('id', $alumno->estado->estado_id)->first();
            $razon = $razon ? $razon->descripcion : '';
            abort(403, 'Matricula Inhabilitada' . (guard() == 'admin' ? ' - ' . $razon : ''));
        }

        $semestre = $this->inicializarSemestre($request);

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_cursos_faltantes_nivelacion ?,?,?,?,?,?,?', [
            $alumno->getId(), $alumno->Escuela, $alumno->Curricula, $semestre, 'E', 'A', 'Z'
        ]));

        $cursos->map(function ($curso) use ($semestre, $alumno) {
            $curso->nombre = utf8_encode($curso->nombre);
            $curso->nombrecompleto = utf8_encode($curso->nombrecompleto);
            $curso->nombreescuela = utf8_encode($curso->nombreescuela);
            $curso->correlativo = utf8_encode($curso->correlativo);
            $rendimiento = Rendimiento::where('Alumno', $curso->alumno)->where('Semestre', $semestre)
                ->where('Curso', $curso->curso)->first();
            $curso->rendimiento = $rendimiento ? $rendimiento->Rendimiento : 0;
            $curso->modificable = $rendimiento ? $rendimiento->modificable : true;
            $curso->seccion = $rendimiento ? $rendimiento->Seccion . '-' . $rendimiento->Grupo : '1-1';
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                ->where('Curso', $curso->curso)
                ->where('Semestre', '>=', '2015-1')
                ->where('Semestre', '!=', '2017-0')
                ->where('Semestre', '!=', $semestre)
                ->count();

            if ($curso->veces >= 3) {
                if (!$alumno->reconsiderado && !$alumno->reintegrado()) {
                    $alumno->update([
                        'Activo' => 0,
                        'razon_desactivado' => '2018-0. Situacion academica en proceso de normalizacion. (' . $curso->veces . ')',
                        'matricula_especial' => 1
                    ]);
                }
                //   if (!$alumno->reconsiderado && !$alumno->reintegrado()) {
                if ($alumno->estado->estado_id == 1) {
                    if (!$alumno->reconsiderado && !$alumno->reintegrado()) {
                        $alumno->update([
                            'Activo' => 0,
                            'razon_desactivado' => '2018-0. Situacion academica en proceso de normalizacion. (' . $curso->veces . ')',
                            'matricula_especial' => 1
                        ]);
                        $alumno->estado->update([
                            'puede_matricularse' => 0,
                            'tipo_matricula' => 'ninguna',
                            'estado_id' => 23
                        ]);
                    }
                }
            }
            //   $curso->grupos = collect(DB::connection('sqlsrv')->select('EXEC kw_secciones_programadas ?,?,?,?,?,?',
            //      [$alumno->Sede, $alumno->Escuela, $alumno->Curricula, $curso->curso, $semestre, 'B']));
            return $curso;
        });

        $cursos = json_encode($cursos);

        $semestreoriginalEstudiante = $alumno->rendimientosSinCurriculaSinSemestre()->select('Semestre', 'Alumno')->where('TipoAprobado', 'M')
            ->distinct()->orderBy('Semestre', 'ASC')->first();

        $semestreoriginalEstudiante = $semestreoriginalEstudiante ? $semestreoriginalEstudiante->Semestre : '2017-2';
        $semestreoriginalEstudiante = $alumno->SemestreIngreso ? $alumno->SemestreIngreso : $semestreoriginalEstudiante;

        $ciclo_maximo = Semestre::select('Semestre')->where('Semestre', '>=', $semestreoriginalEstudiante)
            ->where('Semestre', 'NOT LIKE', '%-0')->where('Semestre', '<', $semestre)->where('Activo', 1)->distinct()->count();

        $boleta_matricula = Boleta::where('alumno', $alumno->getId())->where('semestre', $semestre)->where('tipo', 'M')->first();
        $boletas_creditos = Boleta::where('alumno', $alumno->getId())->where('semestre', $semestre)->where('tipo', 'C')->get();

        list($promedios, $creditos_posibles) = $this->getPromedioAnterior($alumno, $semestre);


        //if ($alumno->reconsiderado || $alumno->reintegrado()) {
        if ($alumno->estado->tipo_matricula == 'condicionada') {
            $fecha_compromiso = Fundado::where('alumno_id', $alumno->getId())->first();
            return view('app.nivelacion.alumnos.matricula.create_reconsideracion',
                compact('cursos', 'semestre', 'alumno', 'ciclo_maximo', 'fecha_compromiso', 'boleta_matricula', 'boletas_creditos', 'promedios', 'creditos_posibles', 'rendimientos_eliminados'));
        }

        if ($alumno->matricula_especial) {
            return abort(403, 'Situación académica en proceso de normalización, ley 30220.');
            return view('app.nivelacion.alumnos.matricula.create_alt',
                compact('cursos', 'alumno', 'ciclo_maximo', 'boleta_matricula', 'boletas_creditos'));
        }


        return view('app.nivelacion.alumnos.matricula.create',
            compact('cursos', 'semestre', 'alumno', 'ciclo_maximo', 'boleta_matricula', 'boletas_creditos', 'promedios', 'creditos_posibles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Alumno $alumno
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Alumno $alumno, MatriculaRequest $request)
    {
        if (user()->esConsultas()) {
            return back();
        }
        if (guard() == 'alumno') {
            abort(403);
        }
        $semestre = $this->inicializarSemestre($request);
        /*  if (!user()->administrador()) {
              return back();
          }
        */
        if (!$alumno->Activo) {
            return response(['message' => 'Alumno Desactivado'], 403);
        }
        if ($alumno->pago) {
            return response(['message' => 'No se pueden hacer cambios, la matrícula ya esta verificada'], 403);
        }

        if ($alumno->matricula_especial) {
            if ($request->get('veces') < 3) {
                return response([
                    'msg' => 'Error'
                ], 403);
            }
        }

        $rendimiento = Rendimiento::create([
            'Alumno' => $alumno->getId(),
            'Curso' => $request->get('curso'),
            'Escuela' => $request->get('escuela'),
            'Curricula' => $request->get('curricula'),
            'Seccion' => explode('-', $request->get('seccion'))[0] ?: '1',
            'Grupo' => explode('-', $request->get('seccion'))[1] ?: '1',
            'Semestre' => $semestre,
            'TipoAprobado' => 'M',
            'Vez' => $request->get('veces'),
            'Promedio' => 0,
            'PromedioAntes' => 0,
            'UsuarioRegistro' => user()->getId(),
            'Aplazado' => 'NP',
            'EsAplazado' => 0,
            'Observaciones' => 'Matricula Nivelación 2018-0'
        ]);

        return response([
            'rendimiento' => $rendimiento->Rendimiento
        ], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Alumno $alumno, $semestre, MatriculaRequest $request)
    {


        $semestre = Semestre::findOrFail($semestre);
        $cursos = $alumno->rendimientosSinCurricula($semestre->Semestre)->get();

        $cursos->map(function ($curso) use ($alumno, $semestre) {
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')->where('Semestre', '!=', '2017-0')
                ->where('Semestre', '!=', '2018-0')
                ->count();
        });

        $matricula = Matricula::where('alumno', $alumno->getId())->where('semestre', $semestre->Semestre)->first();
        if (!$matricula) {
            $matricula = new Matricula;
            $matricula->fecha_creacion = $cursos->first() ? Carbon::parse($cursos->sortBy('FechaRegistro')->first()->FechaRegistro) : '1900-00-00';
            $matricula->usuario_creacion = $cursos->first() ? $cursos->sortBy('FechaRegistro')->first()->UsuarioRegistro : 'No encontrado';
            $matricula->usuario_modificacion = '';
            $matricula->codigo = '-----';
        }

        if ($alumno->reintegrado()) {
            return PDF::loadView('app.nivelacion.alumnos.matricula.show_reconsideracion', compact('cursos', 'alumno', 'semestre', 'matricula'))->stream('Ficha de matricula - ' . $alumno->getId() . '.pdf');
        }
        return PDF::loadView('app.nivelacion.alumnos.matricula.show', compact('cursos', 'alumno', 'semestre', 'matricula'))->stream('Ficha de matricula - ' . $alumno->getId() . '.pdf');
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
        if (!user()->administrador() && !user()->esDirectorEscuela()) {
            abort(403, 'No puede modificar esta matricula');
        }

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_alumnos_cursos_matriculados ?,?,?', [
            $alumno->getId(), $alumno->Escuela, $semestre
        ]));;

        $cursos->map(function ($curso) {
            $curso->nombre = utf8_encode($curso->nombre);
            return $curso;
        });

        return view('app.alumno.matricula.edit', compact('cursos', 'alumno', 'semestre'));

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
     * @param Alumno $alumno
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Alumno $alumno, $id)
    {
        /*
        if (!user()->administrador()) {
            return response([
                'msg' => 'No se puede modificar'
            ], 401);
        }
        */
        if (guard() == 'alumno') {
            return response([
                'msg' => 'No se puede modificar'
            ], 401);
        }
        if (user()->esConsultas()) {
            return response([
                'msg' => 'No se puede modificar'
            ], 401);
        }
        $rendimiento = Rendimiento::findOrFail($id);
        $rendimiento_audit = $rendimiento->toArray();
        unset($rendimiento_audit['Rendimiento']);
        $rendimiento_audit['razon_eliminacion'] = utf8_decode('Eliminado normalmente');
        $rendimiento_audit['usuario'] = user()->getName();
        $rendimiento_audit['fecha_eliminacion'] = Carbon::now()->toDateTimeString();

        RendimientoEliminado::create($rendimiento_audit);

        //$rendimiento->delete();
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
        $promedios = DB::connection('sqlsrv')->select("exec spIT_CAPromedioAnteriorNuevisimo ?,?,?,?", [$alumno->alumno, $alumno->Escuela, $alumno->Curricula, $semestre])[0];
        //dd($creditos_aprobados);


        $creditos_posibles = $promedios->creditosaprobados > 11 ? ($promedios->promediosemestreanterior >= 13 ? 25 : 24) : 11;

        if ($alumno->forzar_regular == 1) {
            $creditos_posibles = $creditos_posibles > 24 ? $creditos_posibles : 24;
        }
        if ($alumno->forzar_regular == 2) {
            $creditos_posibles = 25;
        }
        if ($alumno->forzar_regular == 3) {
            $creditos_posibles = 29;
            return array($promedios, $creditos_posibles);
        }

        return array($promedios, $creditos_posibles);
    }
}
