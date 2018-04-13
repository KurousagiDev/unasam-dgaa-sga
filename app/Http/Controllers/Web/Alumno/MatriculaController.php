<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\Boleta;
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
            if (!in_array($alumno->Escuela, ['10', '11', '05', '04', '25', '08', '16', '18', '19', '21', '24', '26', '27', '28', '29', '34'
            ])
            ) {
                abort(403, 'Matrícula fuera de fecha');
            }
            if ($alumno->escuela->horario()) {
                if (!$alumno->escuela->horario()->validado) {
                    abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
                }
            } else {
                abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
            }
        }
        if (user()->esConsultas()) {
            abort(403);
        }

        $semestre = $this->inicializarSemestre($request);
        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();
        if (!$estado_alumno->puede_matricularse) {
            $razon = DB::connection('sqlsrv')->table('sga.estados')->where('id', $estado_alumno->estado_id)->first();
            $razon = $razon ? $razon->descripcion : '';
            abort(403, 'Matricula Inhabilitada' . (guard() == 'admin' ? ' - ' . $razon : ''));
        }

        $rendimientos_eliminados = (object)DB::connection('sqlsrv')->select('EXEC kw_alumno_rendimientos_eliminados ?,?', [
            $alumno->getId(), $semestre
        ]);

        if ($estado_alumno->tipo_matricula == 'condicionada') {
            $fecha_compromiso = Fundado::where('alumno_id', $alumno->getid())->first();
            return view('app.alumno.matricula.create_reconsideracion',
                compact('cursos', 'semestre', 'alumno', 'ciclo_maximo', 'fecha_compromiso', 'boleta_matricula', 'boletas_creditos', 'promedios', 'creditos_posibles', 'rendimientos_eliminados'));
        }
        if ($alumno->matricula_especial) {
            return abort(403, 'Situación académica en proceso de normalización, ley 30220.');
            return view('app.nivelacion.alumnos.matricula.create_alt',
                compact('cursos', 'alumno', 'ciclo_maximo', 'boleta_matricula', 'boletas_creditos'));
        }

        return view('app.alumno.matricula.create',
            compact('semestre', 'alumno', 'rendimientos_eliminados'));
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
            // return back();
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

        $valida_matricula = DB::connection('sqlsrv')->select("EXEC sga.kw_valida_matricula ?,?,?,?,?,?", [
            $alumno->Escuela, $alumno->Curricula, $request->get('curso'), $semestre, $alumno->getId(),
            $creditos_maximos
        ]);
        /*
         *Revisa si el alumno tiene cruces de horario
    */
        $cruces = DB::connection('sqlsrv')->select("exec kw_cruce_horario ?,?,?,?,?,?,?", [
            $alumno->getId(), $alumno->Escuela, $alumno->Curricula, $request->get('curso'),
            explode('-', $request->get('seccion'))[0] ?: '1', explode('-', $request->get('seccion'))[1] ?: '1',
            $semestre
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
            '01', $alumno->Escuela, $alumno->Curricula, $request->get('curso'), $semestre,
            explode('-', $request->get('seccion'))[0] ?: '1', explode('-', $request->get('seccion'))[1] ?: '1'
        ]);

        $carga_completa = $carga_completa ? $carga_completa->permitido : 0;
        //dd
        if ($carga_completa == 0) {
            return response([
                'message' => 'No se puede matricular a este curso, su capacidad esta completa'
            ], 403);
        }

        $promedios = collect(DB::connection('sqlsrv')->select("exec sga.kw_alumno_promedio_semestre_anterior ?,?,?,?", [
            $alumno->alumno, $alumno->Escuela, $alumno->Curricula, $semestre
        ]))->first();

        $creditos_posibles = 11;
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
        if ($alumno->forzar_regular == 4) {
            $condicion = 'Regular';
            $creditos_posibles = 24;
        }

        $creditos_matriculados = Rendimiento::select(DB::raw('COUNT(CursoNumeroCreditos) as creditos'))->join('Curso', function ($join) {
            $join->on('Curso.Escuela', '=', 'Rendimiento.Escuela');
            $join->on('Curso.Curricula', '=', 'Rendimiento.Curricula');
            $join->on('Curso.Curso', '=', 'Rendimiento.Curso');
        })->where('Rendimiento.Semestre', $semestre)
            ->get();
        dd($creditos_matriculados);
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
            'Observaciones' => 'Matricula 2018-1'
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
        if (guard() == 'alumno') {
            if ($alumno->escuela->horario()) {
                if (!$alumno->escuela->horario()->validado) {
                    abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
                }
            } else {
                abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
            }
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
                ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')
                ->where('Semestre', '!=', '2017-0')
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

        $alumno->costo_matricula = 30;

        if ($alumno->tipo_matricula == 'extemporanea') {
            $alumno->costo_matricula = 45;
        }
        if ($alumno->tipo_matricula == 'ingresante') {
            $alumno->costo_matricula = 10;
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
        if (guard() == 'alumno') {
            if (!in_array($alumno->Escuela, ['10', '11', '05', '04', '25', '08', '16', '18', '19', '21', '24', '26', '27', '28', '29', '34'
            ])
            ) {
                abort(403, 'Matrícula fuera de fecha');
            }
            if ($alumno->escuela->horario()) {
                if (!$alumno->escuela->horario()->validado) {
                    abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
                }
            } else {
                abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
            }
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
        $curso = $rendimiento->curso;
        $ciclo = $curso->ciclo ? $curso->ciclo->Valor : 1;
        $minimo = MinimoCicloAlumno::select('alumnos_requeridos')->where('escuela_id', (int)$rendimiento->Escuela)->where('semestre', $rendimiento->Semestre)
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
            ->where('Rendimiento.Escuela', $alumno->Escuela)
            ->where('Rendimiento.TipoAprobado', 'M')
            ->where('Rendimiento.Curso', $rendimiento->Curso)
            ->where('Rendimiento.Curricula', $rendimiento->Curricula)
            ->where('Rendimiento.Seccion', $rendimiento->Seccion)
            ->where('Rendimiento.Semestre', $rendimiento->Semestre)
            ->where('CursoProgramado.tipo', '!=', 'H')->select('Rendimiento.Alumno')->distinct('Rendimiento.Alumno')->pluck('Alumno')->count();

        if (!user()->administrador()) {
            if ($matriculados - 1 < (int)$minimo) {
                return response([
                    'message' => 'No se puede eliminar, el curso bajaria del número mínimo de alumnos.',
                    'minimo' => $minimo,
                    'matriculados' => $matriculados
                ], 401);
            }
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
