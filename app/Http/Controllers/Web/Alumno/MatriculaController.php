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
use Carbon\Carbon;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class MatriculaController extends Controller
{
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

        $semestre = '2017-2';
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
                ->where('Semestre', '!=', '2017-2')
                ->count();

            if ($curso->veces >= 3) {
                if ($alumno->getId() != '072.0608.296' && $alumno->getId() != '082.1203.146' && $alumno->getId() != '98.0638.5.AM' && $alumno->getId() != '00.0059.5.AM') {
                    if (!$alumno->reconsiderado) {
                        $alumno->update([
                            'Activo' => 0,
                            'razon_desactivado' => '2017-2. Situación académica en proceso de normalización. (' . $curso->veces . ')',
                            'matricula_especial' => 1
                        ]);
                    }
                }
            }
            $curso->grupos = collect(DB::connection('sqlsrv')->select('EXEC kw_secciones_programadas ?,?,?,?,?,?',
                [$alumno->Sede, $alumno->Escuela, $alumno->Curricula, $curso->curso, $semestre, 'B']));


            return $curso;
        });
        $cursos = json_encode($cursos);

        $semestreoriginalEstudiante = $alumno->rendimientosSinCurriculaSinSemestre()->select('Semestre', 'Alumno')->where('TipoAprobado', 'M')
            ->distinct()->orderBy('Semestre', 'ASC')->first();

        $semestreoriginalEstudiante = $semestreoriginalEstudiante ? $semestreoriginalEstudiante->Semestre : '2017-1';
        $semestreoriginalEstudiante = $alumno->SemestreIngreso ? $alumno->SemestreIngreso : $semestreoriginalEstudiante;

        $ciclo_maximo = Semestre::select('Semestre')->where('Semestre', '>=', $semestreoriginalEstudiante)
            ->where('Semestre', 'NOT LIKE', '%-0')->where('Semestre', '<', '2017-2')->where('Activo', 1)->distinct()->count();

        $boleta_matricula = Boleta::where('alumno', $alumno->getId())->where('semestre', '2017-2')->where('tipo', 'M')->first();
        $boletas_creditos = Boleta::where('alumno', $alumno->getId())->where('semestre', '2017-2')->where('tipo', 'C')->get();

        list($promedios, $creditos_posibles) = $this->getPromedioAnterior($alumno, $semestre);

        $rendimientos_eliminados = (object)DB::connection('sqlsrv')->select('EXEC kw_alumno_rendimientos_eliminados ?,?', [
            $alumno->getId(), $semestre
        ]);

        if ($alumno->getId() != '072.0608.296' && $alumno->getId() != '082.1203.146' && $alumno->getId() != '98.0638.5.AM' && $alumno->getId() != '00.0059.5.AM') {
            if ($alumno->reconsiderado) {
                $fecha_compromiso = Fundado::where('alumno_id', $alumno->getid())->first();
                return view('app.alumno.matricula.create_reconsideracion',
                    compact('cursos', 'semestre', 'alumno', 'ciclo_maximo', 'fecha_compromiso', 'boleta_matricula', 'boletas_creditos', 'promedios', 'creditos_posibles', 'rendimientos_eliminados'));
            }
            if ($alumno->matricula_especial) {
                return abort(403, 'Situación académica en proceso de normalización, ley 30220.');
                return view('app.nivelacion.alumnos.matricula.create_alt',
                    compact('cursos', 'alumno', 'ciclo_maximo', 'boleta_matricula', 'boletas_creditos'));
            }
        }

        return view('app.alumno.matricula.create',
            compact('cursos', 'semestre', 'alumno', 'ciclo_maximo', 'boleta_matricula', 'boletas_creditos', 'promedios', 'creditos_posibles', 'rendimientos_eliminados'));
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
            return back();
        }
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

        /*
         *Revisa si el alumno tiene cruces de horario
    */
        $cruces = DB::connection('sqlsrv')->select("exec kw_cruce_horario ?,?,?,?,?,?,?", [
            $alumno->getId(), $alumno->Escuela, $alumno->Curricula, $request->get('curso'),
            explode('-', $request->get('seccion'))[0] ?: '1', explode('-', $request->get('seccion'))[1] ?: '1',
            '2017-2'
        ]);

        array_map(function ($cruce) {
            return $cruce->Nombre = utf8_encode($cruce->Nombre);
        }, $cruces);
        $cruces = json_decode(json_encode($cruces), true);


        if ($cruces) {
            return response([
                'message' => 'Tiene un cruce de horarios con: ' . implode(', ', array_column($cruces, 'Nombre')) . ' - ' . implode(', ', array_column($cruces, 'horas')),
                'cantidad' => count($cruces)
            ], 403);
        }

        /**
         * Revisa si la capacidad esta cumplida
         */

        $carga_completa = DB::connection('sqlsrv')->selectOne("exec kw_revisar_capacidad_maxima ?,?,?,?,?,?,?", [
            '01', $alumno->Escuela, $alumno->Curricula, $request->get('curso'), '2017-2',
            explode('-', $request->get('seccion'))[0] ?: '1', explode('-', $request->get('seccion'))[1] ?: '1'
        ]);

        $carga_completa = $carga_completa ? $carga_completa->permitido : 0;
        //dd
        if ($carga_completa == 0) {
            return response([
                'message' => 'No se puede matricular a este curso, su capacidad esta completa'
            ], 403);
        }

        $rendimiento = Rendimiento::create([
            'Alumno' => $alumno->getId(),
            'Curso' => $request->get('curso'),
            'Escuela' => $request->get('escuela'),
            'Curricula' => $request->get('curricula'),
            'Seccion' => explode('-', $request->get('seccion'))[0] ?: '1',
            'Grupo' => explode('-', $request->get('seccion'))[1] ?: '1',
            'Semestre' => '2017-2',
            'TipoAprobado' => 'M',
            'Vez' => $request->get('veces') + 1,
            'Promedio' => 0,
            'PromedioAntes' => 0,
            'UsuarioRegistro' => user()->getId(),
            'Aplazado' => 'NP',
            'EsAplazado' => 0,
            'Observaciones' => 'Matricula 2017-2'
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
        if(guard()!='admin'){
            return abort(403, 'La matrícula aún no ha comenzado');

        }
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

        if ($alumno->reconsiderado) {
            return PDF::loadView('app.alumno.matricula.show_reconsideracion', compact('cursos', 'alumno', 'semestre', 'matricula'))->stream('Ficha de matricula - ' . $alumno->getId() . '.pdf');

        }
        return PDF::loadView('app.alumno.matricula.show', compact('cursos', 'alumno', 'semestre', 'matricula'))->stream('Ficha de matricula - ' . $alumno->getId() . '.pdf');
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
        if (!user()->administrador()) {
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
