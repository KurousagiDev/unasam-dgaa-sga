<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\Ciclo;
use App\Fundado;
use App\Http\Requests\MatriculaRequest;
use App\Matricula;
use App\Models\Sga\MinimoCicloAlumno;
use App\Rendimiento;
use App\RendimientoEliminado;
use App\Semestre;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use DB;
use PDF;
use Illuminate\Http\Request;

use Faker\Provider\Uuid;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Sga\Constancia;

class MatriculaController extends Controller
{
    use AsignaVariables;

    public function __construct()
    {
        $this->middleware('matricula_habilitada', ['only' => ['store', 'destroy', 'update']]);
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
        return view('app.alumno.matricula.index', compact('semestres', 'alumno', 'ciclos'));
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
        if (guard() == 'alumno' || guard() == 'admin') {

            if (!user()->administrador()) {
                if (!config('settings.intencion_matricula')) {
                    if ($alumno->escuela->horario()) {
                        if (!$alumno->escuela->horario()->validado) {
                            abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
                        }
                    } else {
                        abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
                    }
                }
            }
        }

        $semestre = $this->inicializarSemestre($request);
        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();

        if (!$estado_alumno->puede_matricularse) {
            $razon = DB::connection('sqlsrv')->table('sga.estados')->where('id', $estado_alumno->estado_id)->first();
            $razon = $razon ? $razon->descripcion : '';
            return view('errors.401', compact('alumno', 'razon'));
            abort(401, utf8_encode($razon));
        }

        if (!user()->administrador()) {
            if (!$estado_alumno->esta_matriculado) {
                abort(403, 'Usted no se encuentra matriculado el semestre 2018-2.');
            }
            if (!$alumno->Activo) {
                abort(403, 'Alumno no activo');
            }
        }


        $rendimientos_eliminados = (object)DB::connection('sqlsrv')->select('EXEC kw_alumno_rendimientos_eliminados ?,?', [
            $alumno->getId(), $semestre
        ]);


        /*
        if ($estado_alumno->tipo_matricula == 'condicionado') {
            $fecha_compromiso = Fundado::where('alumno_id', $alumno->getid())->first();
            return view('app.alumno.matricula.create_reconsideracion',
                compact('cursos','estado_alumno', 'semestre', 'alumno', 'ciclo_maximo', 'fecha_compromiso', 'boleta_matricula', 'boletas_creditos', 'promedios', 'creditos_posibles', 'rendimientos_eliminados'));
        }

        if ($alumno->matricula_especial) {
            return abort(403, 'Situación académica en proceso de normalización, ley 30220.');
            return view('app.nivelacion.alumnos.matricula.create_alt',
                compact('cursos', 'alumno', 'ciclo_maximo', 'boleta_matricula', 'boletas_creditos'));
        }
        */

        return view(
            'app.alumno.matricula.create',
            compact('semestre', 'alumno', 'rendimientos_eliminados', 'estado_alumno')
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Alumno $alumno
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Alumno $alumno, $semestre, MatriculaRequest $request)
    {

        //$semestre = $this->inicializarSemestre($request);
        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->firstOrFail();


        if (!user()->administrador()) {
            if ($estado_alumno && !$estado_alumno->puede_matricularse && $alumno->SemestreIngreso !== '2021-1') {
                $razon = DB::connection('sqlsrv')->table('sga.estados')->where('id', $estado_alumno->estado_id)->first();
                $razon = $razon ? $razon->descripcion : '';
                return view('errors.401', compact('alumno', 'razon'));
                abort(401, utf8_encode($razon));
            }
        }

        /*
         * TODO
         * Generalizar para todos los ciclos de nivelación
         */
        if ($semestre == '2022-2') {
            if (!user()->administrador()) {
                abort(403, 'No se puede imprimir una ficha para la prematrícula');
            }
        }
        $semestre = Semestre::findOrFail($semestre);
        $cursos = $alumno->rendimientosSinCurricula($semestre->Semestre)->get();

        $cursos->map(function ($curso) use ($alumno, $semestre) {
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')
                ->where('Semestre', '!=', '2017-0')
                ->where('Semestre', '!=', '2018-0')
                ->where('Semestre', '!=', '2019-0')
                ->where('Semestre', '!=', '2020-0')
                ->where('Semestre', '!=', '2022-0')
                ->where('Semestre', '!=', $semestre->Semestre)
                ->count() + 1;
        });

        $matricula = Matricula::where('alumno', $alumno->getId())->where('semestre', $semestre->Semestre)->first();
        if (!$matricula) {
            $matricula = new Matricula;
            $matricula->fecha_creacion = $cursos->first() ? Carbon::parse($cursos->sortBy('FechaRegistro')->first()->FechaRegistro) : '1900-00-00';
            $matricula->usuario_creacion = $cursos->first() ? $cursos->sortBy('FechaRegistro')->first()->UsuarioRegistro : 'No encontrado';
            $matricula->usuario_modificacion = '';
            $matricula->codigo = '-----';
        }

        $alumno->costo_matricula = 30;

        if ($alumno->tipo_matricula == 'extemporanea') {
            $alumno->costo_matricula = 45;
        }
        if ($alumno->tipo_matricula == 'ingresante') {
            $alumno->costo_matricula = 40;
        }
        if ($semestre->Semestre == '2020-1') {
            $alumno->costo_matricula = 0;
        }


        $estado_alumno = $alumno->estado()->where('semestre', $semestre->Semestre)->firstOrFail();

        if (!user()->administrador()) {
            if ($estado_alumno && !$estado_alumno->puede_matricularse) {
                $razon = DB::connection('sqlsrv')->table('sga.estados')->where('id', $estado_alumno->estado_id)->first();
                $razon = $razon ? $razon->descripcion : '';
                return view('errors.401', compact('alumno', 'razon'));
            }
        }

        $validacion = $alumno->matriculas()->where('semestre', $semestre->Semestre)->first();
        if (!$validacion) {
            return PDF::loadView('app.alumno.matricula.show', compact('cursos', 'alumno', 'semestre', 'matricula', 'estado_alumno', 'validacion'))->stream('Ficha de matricula - ' . $alumno->getId() . ' - ' . $semestre->Semestre . '.pdf');
        }

        $constancia_generada = !is_null($alumno->matriculas()->where('semestre', $semestre->Semestre)->first()->uuid);
        if ($constancia_generada) {
            return redirect('/constancias/verificar/' . $validacion->uuid);
        }

        $tipo = 'matricula/' . $semestre->Semestre;

        $numero = Constancia::where('tipo', $tipo)->get()->count();

        $constancia = Constancia::create([
            'uuid' => Uuid::uuid(),
            'codigo' => 'C' . $semestre->Semestre . '-MATRICULA-' . Carbon::now()->timestamp . '-' . $alumno->id,
            'numero' => $numero + 1,
            'tipo' => $tipo,
            'receptor_id' => $alumno->getId(),
            'receptor_type' => get_class($alumno),
            'emisor_id' => user()->getId(),
            'emisor_type' => get_class(user())
        ]);


        $validacion->uuid = $constancia->uuid;
        $validacion->save();

        $alumno->rendimientosSinCurricula($semestre->Semestre)->update([
            'modificable' => false
        ]);


        $pdf = PDF::loadView('app.alumno.matricula.show',  compact('cursos', 'alumno', 'semestre', 'matricula', 'estado_alumno', 'validacion'))
            ->save(storage_path('app/public/constancias/' . $tipo . '/' . $constancia->codigo . '.pdf'));

        return redirect('/constancias/verificar/' . $constancia->uuid);

        // return view('pages.alumno.matricula.show', compact('cursos', 'alumno', 'semestre','matricula'));
    }

    public function apiMontoMatricula($dni)
    {
        $semestre = $this->inicializarSemestre();

        $alumno = Alumno::joinRendimiento()->where('Rendimiento.Semestre', $semestre)->where('alumnos.Dni', $dni)->firstOrFail();

        $total_pago = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_calcula_monto_matricula_semestre ?, ?', [$alumno->codigo, $semestre]);
        $total_pago = $this->convierteConsultaAObjeto($total_pago);

        return $total_pago;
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
        if (!user()->administrador()) {
            //  abort(403, 'El proceso de matrícula no ha comenzado');
        }

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_alumnos_cursos_matriculados ?,?,?', [
            $alumno->getId(), $alumno->Escuela, $semestre
        ]));

        $cursos->map(function ($curso) use ($alumno) {
            $curso->usuario = utf8_encode($curso->usuario);
            $curso->nombre = utf8_encode($curso->nombre);
            $curso->veces = $alumno->rendimientosSinCurricula()
                ->where('Curso', $curso->curso)->where('Semestre', '>=', '2015-1')
                ->where('Semestre', '!=', '2017-0')
                ->where('Semestre', '!=', '2018-0')
                ->where('Semestre', '!=', '2019-0')
                ->where('Semestre', '!=', '2020-0')
                ->where('Semestre', '!=', '2021-0')
                ->where('Semestre', '!=', '2022-0')
                ->where('Semestre', '!=', '20221R')
                ->count();
            return $curso;
        });
        $retiros = $alumno->retiros_materia()->get();
        return view('app.alumno.matricula.edit', compact('cursos', 'alumno', 'semestre', 'retiros'));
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
     * @return \Illuminate\Http\Response
     */
    public function destroy(Alumno $alumno, $id)
    {
        if (user()->esConsultas()) {
            return response([
                'message' => 'No se puede modificar'
            ], 403);
        }


        if ($alumno->pago == 1) {
            return response([
                'message' => 'No se puede modificar, ya está validado'
            ], 401);
        }
        $rendimiento = Rendimiento::findOrFail($id);

        if (guard() == 'admin') {
        }
        if (guard() == 'alumno') {
            if (!$rendimiento->modificable) {
                return response([
                    'msg' => 'No se puede modificar'
                ], 401);
            }

            if ($rendimiento->Alumno != $alumno->getId()) {
                abort(403);
            }
        }


        if (!user()->administrador()) {
            if (!$rendimiento->modificable) {
                return response([
                    'message' => 'No se puede modificar'
                ], 403);
            }
            /*  abort(403);*/
        }


        $rendimiento_audit = $rendimiento->toArray();
        // unset($rendimiento_audit['Rendimiento']);
        $rendimiento_audit['razon_eliminacion'] = utf8_decode('Eliminado normalmente');
        $rendimiento_audit['usuario'] = user()->getName();
        $rendimiento_audit['fecha_eliminacion'] = Carbon::now()->toDateTimeString();

        RendimientoEliminado::create($rendimiento_audit);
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
            if (!config('settings.intencion_matricula')) {
                if ($matriculados - 1 < (int)$minimo) {
                    return response([
                        'message' => 'No se puede eliminar, el curso bajaria del número mínimo de alumnos.',
                        'minimo' => $minimo,
                        'matriculados' => $matriculados
                    ], 401);
                }
            }
            /* if (user()->getId() != 69)

        */
        }
        if ($rendimiento->Semestre != config('settings.semestre')) {
            abort(403);
        }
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
