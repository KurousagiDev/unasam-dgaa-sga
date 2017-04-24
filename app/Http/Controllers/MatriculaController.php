<?php

namespace App\Http\Controllers;

use App\Alumno;

use App\Ciclo;
use App\Http\Requests\MatriculaRequest;
use App\Matricula;
use App\Rendimiento;
use App\Semestre;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use Validator;
use PDF;

class MatriculaController extends Controller
{
    /**
     * Retorna la lista de matriculas del alumno
     *
     * @param Alumno $alumno
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(Alumno $alumno, MatriculaRequest $request)
    {
        $semestres = $alumno->rendimientosSinCurricula()->where('TipoAprobado', 'M')->select('Semestre')->distinct()->lists('Semestre');
        $ciclos = Ciclo::whereBetween('Valor', [1, 12])->orderBy('Valor')->get();
        return view('pages.alumno.matricula.index', compact('semestres', 'alumno', 'ciclos'));
    }

    /**
     * Retorna el formulario para crear un nuevo alumno
     *
     * @param Alumno $alumno
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create(Alumno $alumno, MatriculaRequest $request)
    {
        if (guard() == 'alumno') {
            return back();
        }
        
        if (guard() == 'alumno') {
            $valido = $this->checkIfDatosCompletos($alumno);
            if (!$valido) {
                return redirect(route('alumno.edit', $alumno))->with('error', 'Necesitas actualizar tu DNI y otros datos antes de poder matricularte');
            }
        }

        $semestre = config('settings')->semestre;

        $promedios = DB::connection('sqlsrv')->select("exec spIT_CAPromedioAnteriorNuevisimo ?,?,?,?", [$alumno->alumno, $alumno->Escuela, $alumno->Curricula, $semestre])[0];
        $promedios->creditosaprobados = DB::connection('sqlsrv')->select("SELECT SUM(NumeroCreditos) AS suma FROM Curso C INNER JOIN Rendimiento R ON C.Curso = R.Curso AND C.Escuela = R.Escuela AND C.Curricula = R.Curricula
        WHERE R.Alumno = ? AND R.Escuela = ? AND R.TipoAprobado = ? AND R.Semestre IN ('2016-2')", [
            $alumno->alumno, $alumno->Escuela, 'M'
        ])[0]->suma;


        $cursos = collect(DB::connection('sqlsrv')
            ->select('EXEC kw_cursos_faltantes ?,?,?,?,?,?,?', [$alumno->getId(), $alumno->Escuela, $alumno->Curricula, $semestre, 'E', 'A', 'Z']));
        // $horarios = Horario::all();

        $cursos->map(function ($curso) use ($semestre, $alumno) {
            $curso->nombre = utf8_encode($curso->nombre);
            $curso->nombrecompleto = utf8_encode($curso->nombrecompleto);
            $curso->nombreescuela = utf8_encode($curso->nombreescuela);
            $curso->correlativo = utf8_encode($curso->correlativo);
            $grupo = collect(DB::connection('sqlsrv')->select('EXEC kw_secciones_programadas ?,?,?,?,?,?',
                [$alumno->Sede, $alumno->Escuela, $alumno->Curricula, $curso->curso, $semestre, 'B']));
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                ->where('Curso', $curso->curso)->where('Semestre', '>=', '2015-1')
                ->count();
            $grupo->map(function ($grupo) use ($curso, $semestre) {
                $grupo->matriculados = Rendimiento::where('Escuela', $curso->escuela)->where('Curricula', $curso->curricula)
                    ->where('Curso', $curso->curso)->where('Semestre', $semestre)->where('TipoAprobado', 'M')
                    ->where('Seccion', $grupo->seccion)->where('Grupo', $grupo->grupo)->count();
                $grupo->curso = $curso->nombre;
                return $grupo;
            });
            //$curso->nombre = $curso->nombre;
            $curso->grupos = $grupo;
            return $curso;
        });


        $cursos = json_encode($cursos);
        $promedios = json_encode($promedios);

        $alumno->Nombre = utf8_encode($alumno->Nombre);
        $alumno->NombreCompleto = $alumno->NombreCompleto;
        $alumno->Direccion = utf8_encode($alumno->Direccion);
        $alumno->Observaciones = utf8_encode($alumno->Observaciones);
        // $alumno->razon_desactivado =  $alumno->razon_desactivado;
        $alumno->escuela = $alumno->escuela()->first();
        return view('pages.alumno.matricula.create', compact('alumno', 'cursos', 'promedios'));
    }

    public function store(Alumno $alumno, MatriculaRequest $request)
    {
        if (guard() == 'alumno') {
            return back();
        }

        if (!$alumno->Activo) {
            return response(['message' => 'Alumno Desactivado'], 403);
        }
        if ($alumno->pago) {
            return response(['message' => 'No se pueden hacer cambios, la matrícula ya esta verificada'], 403);
        }
        $input = $request->except('_token');

        $input['gruposeccion'] = json_decode($input['gruposeccion']);
        $input['Seccion'] = $input['gruposeccion']->seccion;
        $input['Grupo'] = $input['gruposeccion']->grupo;
        $input['Semestre'] = config('settings')->semestre;
        unset($input['gruposeccion']);
        $input['TipoAprobado'] = 'M';
        $input['UsuarioRegistro'] = user()->getId();
        if (guard() == 'admin') {
            $input['UsuarioRegistro'] = user()->username;
        }
        if ($request->get('tipomatricula') == 'T' && guard() == 'alumno') {
            return response(['No tiene autorización'], 403);
        }


        if ($request->get('Tipo') == 'store') {
            if ($request->get('tipomatricula') == 'T') {
                Rendimiento::create($input);
                return response(['Correcto'], 200);
            }
            $cruces = DB::connection('sqlsrv')->select("exec kw_cruce_horario ?,?,?,?,?,?,?", [
                $alumno->getId(), $alumno->Escuela, $alumno->Curricula, $request->get('Curso'), $input['Seccion'], $input['Grupo'], config('settings')->semestre
            ]);
            $cruces = json_decode(json_encode($cruces), true);

            if ($cruces) {
                return response([
                    'message' => 'Tiene un cruce de horarios con: ' . implode(', ', array_column($cruces, 'Nombre'))
                ], 403);
            }

            Rendimiento::create($input);
        } else {
            Rendimiento::where('Alumno', $input['Alumno'])->where('Semestre', $input['Semestre'])->where('Curso', $input['Curso'])->delete();
        }
    }


    public function edit(Alumno $alumno, $semestre)
    {

        if (guard() != 'admin') {
            return abort(403);
        }
        if (guard() == 'alumno') {
            $valido = $this->checkIfDatosCompletos($alumno);
            if (!$valido) {
                return redirect(route('alumno.edit', $alumno))->with('error', 'Necesitas actualizar tu DNI y otros datos antes de poder matricularte');
            }
        }

        $promedios = DB::connection('sqlsrv')->select("exec spIT_CAPromedioAnteriorNuevisimo ?,?,?,?", [$alumno->alumno, $alumno->Escuela, $alumno->Curricula, $semestre])[0];
        $promedios->creditosaprobados = DB::connection('sqlsrv')->select("SELECT SUM(NumeroCreditos) AS suma FROM Curso C INNER JOIN Rendimiento R ON C.Curso = R.Curso AND C.Escuela = R.Escuela AND C.Curricula = R.Curricula
        WHERE R.Alumno = ? AND R.Escuela = ? AND R.TipoAprobado = ? AND R.Semestre IN ('2016-1')", [
            $alumno->alumno, $alumno->Escuela, 'M'
        ])[0]->suma;


        $curricula = $alumno->rendimientosSinCurricula($semestre)->first()->Curricula;

        $cursos_matriculados = collect(DB::connection('sqlsrv')
            ->select('EXEC spIT_CACursosMatriculados ?,?,?,?', [$alumno->getId(), $alumno->Escuela, $curricula, $semestre]));

        $cursos = collect(DB::connection('sqlsrv')
            ->select('EXEC kw_cursos_faltantes ?,?,?,?,?,?,?', [$alumno->getId(), $alumno->Escuela, $curricula, $semestre, 'E', 'A', 'Z']));
        // $horarios = Horario::all();
        $cursos->map(function ($curso) use ($semestre, $alumno) {
            $curso->nombre = utf8_encode($curso->nombre);
            $curso->nombrecompleto = utf8_encode($curso->nombrecompleto);
            $curso->nombreescuela = utf8_encode($curso->nombreescuela);
            $curso->correlativo = utf8_encode($curso->correlativo);
            $grupo = collect(DB::connection('sqlsrv')->select('EXEC kw_secciones_programadas ?,?,?,?,?,?',
                [$alumno->Sede, $alumno->Escuela, $alumno->Curricula, $curso->curso, $semestre, 'B']));
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                ->where('Curso', $curso->curso)->where('Semestre', '>=', '2015-1')
                ->count();
            $grupo->map(function ($grupo) use ($curso, $semestre) {
                $grupo->matriculados = Rendimiento::where('Escuela', $curso->escuela)->where('Curricula', $curso->curricula)
                    ->where('Curso', $curso->curso)->where('Semestre', $semestre)->where('TipoAprobado', 'M')
                    ->where('Seccion', $grupo->seccion)->where('Grupo', $grupo->grupo)->count();
                $grupo->curso = $curso->nombre;
                return $grupo;
            });
            //$curso->nombre = $curso->nombre;
            $curso->grupos = $grupo;
            return $curso;
        });


        $cursos = json_encode($cursos);
        $promedios = json_encode($promedios);

        $alumno->Nombre = utf8_encode($alumno->Nombre);
        $alumno->NombreCompleto = $alumno->NombreCompleto;
        $alumno->Direccion = utf8_encode($alumno->Direccion);
        $alumno->Observaciones = utf8_encode($alumno->Observaciones);
        // $alumno->razon_desactivado =  $alumno->razon_desactivado;
        $alumno->escuela = $alumno->escuela()->first();

        return view('pages.alumno.matricula.edit', compact('alumno', 'cursos', 'cursos_matriculados', 'promedios'));

    }

    /**
     * Display the specified resource.
     *
     * @param Alumno $alumno
     * @param Semestre $semestre
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Alumno $alumno, $semestre, MatriculaRequest $request)
    {
        if($semestre == '2017-0'){
            return back();
        }
        $semestre = Semestre::findOrFail($semestre);


        $cursos = $alumno->rendimientosSinCurricula($semestre->Semestre)->get();

        $cursos->map(function ($curso) use ($alumno, $semestre) {
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')->where('Semestre','!=','2017-0')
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

        return PDF::loadView('pages.alumno.matricula.show', compact('cursos', 'alumno', 'semestre', 'matricula'))->stream('Ficha de matricula - ' . $alumno->getId() . '.pdf');
        // return view('pages.alumno.prematricula.show', compact('cursos', 'alumno', 'semestre'));
    }

    /**
     * @param Alumno $alumno
     * @return bool
     */
    private function checkIfDatosCompletos(Alumno $alumno)
    {
        $validator = Validator::make($alumno->toArray(), [
            'Direccion' => 'required',
            'Telefono' => 'required',
            'Email' => 'required|email'
        ]);
        $valido = true;
        if ($validator->fails()) {
            $valido = false;
        }
        if (!$alumno->Dni || $alumno->Dni == '        ') {
            $valido = false;
            return $valido;
        }
        return $valido;
    }
}

/**
 *   $grupo->map(function ($grupo) use ($curso, $semestre) {
 * $grupo->horas = CargaLectiva::where('Escuela', $curso->escuela)->where('Curricula', $curso->curricula)
 * ->where('Curso', $curso->curso)->where('Semestre', $semestre)
 * ->where('Seccion', $grupo->seccion)->where('Grupo', $grupo->grupo)->pluck('Horario');
 * $grupo->matriculados = Rendimiento::where('Escuela', $curso->escuela)->where('Curricula', $curso->curricula)
 * ->where('Curso', $curso->curso)->where('Semestre', $semestre)->where('TipoAprobado', 'M')
 * ->where('Seccion', $grupo->seccion)->count();
 * $grupo->curso = $curso->nombre;
 * return $grupo;
 * });
 */


