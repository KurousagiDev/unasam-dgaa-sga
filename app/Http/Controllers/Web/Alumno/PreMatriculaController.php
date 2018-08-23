<?php

namespace App\Http\Controllers\Web\Alumno;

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

class PreMatriculaController extends Controller
{
    use AsignaVariables;

    public function __construct()
    {
        $this->middleware('prematricula');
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
        if (user()->esConsultas()) {
            abort(403);
        }
        $semestre = $this->inicializarSemestre($request);


        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();

        if(!$estado_alumno){
            abort(403, 'No se pudo encontrar al alumno');
        };

        if (!$estado_alumno->puede_matricularse) {
            $razon = DB::connection('sqlsrv')->table('sga.estados')->where('id', $estado_alumno->estado_id)->first();
            $razon = $razon ? $razon->descripcion : '';
            abort(403, 'Matricula Inhabilitada' . (guard() == 'admin' ? ' - ' . $razon : ''));
        }


        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_cursos_faltantes ?,?,?,?,?,?,?', [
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
                ->where('Curso', $curso->curso)->where('Semestre', '>=', '2015-1')
                ->where('Semestre', '!=', '2017-0')
                ->where('Semestre', '!=', '2018-0')
                ->where('Semestre', '!=', $semestre)
                ->count();

            if ($curso->veces >= 3) {
                if (!$alumno->reconsiderado) {
                    $alumno->update([
                        'Activo' => 0,
                        'razon_desactivado' => '2018-2. Situación académica en proceso de normalización. (' . $curso->veces . ')',
                        'matricula_especial' => 1
                    ]);
                }
            }

            return $curso;
        });

        $cursos = json_encode($cursos);

        $semestreoriginalEstudiante = $alumno->rendimientosSinCurriculaSinSemestre()->select('Semestre', 'Alumno')->where('TipoAprobado', 'M')
            ->distinct()->orderBy('Semestre', 'ASC')->first();

        $semestreoriginalEstudiante = $semestreoriginalEstudiante ? $semestreoriginalEstudiante->Semestre : $semestre;
        $semestreoriginalEstudiante = $alumno->SemestreIngreso ? $alumno->SemestreIngreso : $semestreoriginalEstudiante;

        $ciclo_maximo = Semestre::select('Semestre')->where('Semestre', '>=', $semestreoriginalEstudiante)
            ->where('Semestre', 'NOT LIKE', '%-0')->where('Semestre', '<', $semestre)->where('Activo', 1)->distinct()->count();

        list($promedios, $creditos_posibles) = $this->getPromedioAnterior($alumno, $semestre);



        if ($estado_alumno->tipo_matricula == 'condicionado') {
            $fecha_compromiso = Fundado::where('alumno_id', $alumno->getid())->first();
            return view('app.alumno.prematricula.create_reconsideracion',
                compact('cursos', 'semestre', 'alumno', 'ciclo_maximo', 'fecha_compromiso', 'boleta_matricula', 'boletas_creditos', 'promedios', 'creditos_posibles', 'rendimientos_eliminados'));
        }

        if ($alumno->matricula_especial) {
            return abort(403, 'Situación académica en proceso de normalización, ley 30220.');
            return view('app.nivelacion.alumnos.matricula.create_alt',
                compact('cursos', 'alumno', 'ciclo_maximo', 'boleta_matricula', 'boletas_creditos'));
        }


        return view('app.alumno.prematricula.create',
            compact('cursos', 'semestre', 'alumno', 'ciclo_maximo', 'promedios', 'creditos_posibles'));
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
        if (!user()->administrador()) {
            //  return back();
        }

        $semestre = $this->inicializarSemestre($request);

        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();

        if (!$estado_alumno->puede_matricularse) {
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
            'Vez' => $request->get('veces') + 1,
            'Promedio' => 0,
            'PromedioAntes' => 0,
            'UsuarioRegistro' => user()->getId(),
            'Aplazado' => 'NP',
            'EsAplazado' => 0,
            'Observaciones' => 'Prematrícula 2018-2'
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
        /*
         * TODO
         * Generalizar para todos los ciclos de nivelación
         */
        if ($semestre == '2018-0') {
            return redirect(route('nivelacion.alumno.matricula.show', [$alumno, $semestre]));
        }
        $semestre = Semestre::findOrFail($semestre);
        $cursos = $alumno->rendimientosSinCurricula($semestre->Semestre)->get();

        $cursos->map(function ($curso) use ($alumno, $semestre) {
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')->where('Semestre', '!=', '2017-0')
                ->where('Semestre', '!=', '2018-0')
                ->count();

            return $curso;
        });

        $matricula = Matricula::where('alumno', $alumno->getId())->where('semestre', $semestre->Semestre)->first();
        if (!$matricula) {
            $matricula = new Matricula;
            $matricula->fecha_creacion = $cursos->first() ? Carbon::parse($cursos->sortBy('FechaRegistro')->first()->FechaRegistro) : '1900-00-00';
            $matricula->usuario_creacion = $cursos->first() ? $cursos->sortBy('FechaRegistro')->first()->UsuarioRegistro : 'No encontrado';
            $matricula->usuario_modificacion = '';
            $matricula->codigo = '-----';
        }
        /*
                if ($alumno->reconsiderado) {
                    return PDF::loadView('app.alumno.matricula.show_reconsideracion', compact('cursos', 'alumno', 'semestre', 'matricula'))->stream('Ficha de matricula - ' . $alumno->getId() . '.pdf');
                }
        */
        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();
        if ($cursos->max('veces') > 3 && $estado_alumno) {
            if ($estado_alumno->puede_matricularse == 0) {
                return abort(403);
            }
        }

        return PDF::loadView('app.alumno.prematricula.show', compact('cursos', 'alumno', 'semestre', 'matricula'))->stream('Ficha de matricula - ' . $alumno->getId() . '.pdf');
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

        return view('app.alumno.prematricula.edit', compact('cursos', 'alumno', 'semestre'));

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
        if (!user()->administrador()) {
            /*    return response([
                    'msg' => 'No se puede modificar'
                ], 401);
            */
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

        $rendimiento->delete();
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
        $promedios = collect(DB::connection('sqlsrv')->select("exec sga.kw_alumno_promedio_semestre_anterior ?,?,?,?", [
            $alumno->alumno, $alumno->Escuela, $alumno->Curricula, $semestre
        ]))->first();

        $creditos_posibles = 16;
        $condicion = 'Irregular';
        if ($promedios->creditosmatriculados == $promedios->creditosaprobados) {
            $condicion = 'Regular';
            $creditos_posibles = 24;
        }
        if ($promedios->creditosaprobados >= 12) {
            $condicion = 'Regular';
            $creditos_posibles = 24;
            if ($promedios->promediosemestreanterior >= 13) {
                $creditos_posibles = 25;
            }
        }
        if ($alumno->forzar_regular == 3) {
            $condicion = 'Regular';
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

        $promedios->condicion = $condicion;
        $promedios->creditos_posibles = $creditos_posibles;

        return array($promedios, $creditos_posibles);
    }
}
