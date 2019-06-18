<?php

namespace App\Http\Controllers;

use App\Boleta;
use App\DetallePreMatricula;
use App\PreMatricula;
use App\Curso;
use App\Http\Requests\MatriculaRequest;
use App\Rendimiento;
use App\Semestre;
use Illuminate\Http\Request;
use DB;
use Pdf;
use App\Alumno;

use App\Http\Requests;

class PreMatriculaController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param Alumno $alumno
     * @param PreMatriculaRequest $request
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno, PreMatriculaRequest $request)
    {

        return redirect(route('alumno.prematricula.create', $alumno));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create2(Alumno $alumno, PreMatriculaRequest $request)
    {/*
        $promedios = $promedios = DB::connection('sqlsrv')->select("exec spIT_CAPromedioAnteriorNuevisimo ?,?,?,?", [
            $alumno->alumno, $alumno->Escuela, $alumno->Curricula, config('settings')->semestre
        ])[0];
        $prematricula = PreMatricula::where(['Alumno' => $alumno->getId(), 'Escuela' => $alumno->Escuela, 'Semestre' => config('settings')->semestre,])->first();

        if ($prematricula) {
            if ($prematricula->aviso) {
                $cursos_pendientes = DetallePreMatricula::where([
                    'Alumno' => $alumno->getId(),
                    'Escuela' => $alumno->Escuela,
                    'Semestre' => config('settings')->semestre,
                    'tipo' => 'Pendiente'
                ])->get();
                $cursos_actuales = DetallePreMatricula::where([
                    'Alumno' => $alumno->getId(),
                    'Escuela' => $alumno->Escuela,
                    'Semestre' => config('settings')->semestre,
                    'tipo' => 'Actual'
                ])->get();
                return view('pages.prematricula.create', compact('cursos_pendientes', 'cursos_actuales', 'promedios','alumno'));
            }
        }
        if (!$prematricula) {
            PreMatricula::create([
                'Alumno' => $alumno->getId(),
                'Escuela' => $alumno->Escuela,
                'Semestre' => config('settings')->semestre,
                'aviso' => false
            ]);
        }
        $cursos = $alumno->rendimientos()->where('Promedio', '>', '10')->pluck('Curso');
        $cursos_actuales = $alumno->rendimientos('2016-1')->pluck('Curso');
        //  $cursos_pendientes = json_encode($alumno->rendimientos('2016-1')->pluck('Curso'));
        list($cursos_pendientes, $cursos_actuales) = $this->getCursos($alumno, $cursos, $cursos_actuales);

        //  $cursos_actuales = '';
        //  $cursos_pendientes = '';



        return view('pages.prematricula.create', compact('cursos_pendientes', 'cursos_actuales', 'promedios', 'alumno'));
*/

    }

    public function create(Alumno $alumno, MatriculaRequest $request)
    {
        if (!user()->administrador()) {
            //return 'Prematricula Finalizada';
        }
        $semestre = '2017-1';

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
            $curso->seccion = $rendimiento ? $rendimiento->Seccion . '-' . $rendimiento->grupo : '1-1';
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                ->where('Curso', $curso->curso)->where('Semestre', '>=', '2015-1')->where('Semestre', '<', '2017-1')
                ->count();

            if ($curso->veces >= 3) {
                $alumno->update([
                    'Activo' => 0,
                    'razon_desactivado' => 'Situación académica en proceso de normalización. (' . $curso->veces . ')',
                    'matricula_especial' => 1
                ]);
            }

            $grupo = collect(DB::connection('sqlsrv')->select('EXEC kw_secciones_programadas ?,?,?,?,?,?',
                [$alumno->Sede, $alumno->Escuela, $alumno->Curricula, $curso->curso, $semestre, 'B']));
            $grupo->map(function ($grupo) use ($curso, $semestre) {
                /*   $grupo->matriculados = Rendimiento::where('Escuela', $curso->escuela)->where('Curricula', $curso->curricula)
                       ->where('Curso', $curso->curso)->where('Semestre', '2017-1')->where('TipoAprobado', 'M')
                       ->where('Seccion', $grupo->seccion)->where('Grupo', $grupo->grupo)->count();
                   //     $grupo->curso = $curso->nombre;*/
                return $grupo;
            });
            $curso->grupos = $grupo;

            return $curso;
        });
//dd($cursos);
        $cursos = json_encode($cursos);
//dd($cursos);
        $semestreoriginalEstudiante = $alumno->rendimientosSinCurriculaSinSemestre()->select('Semestre', 'Alumno')->where('TipoAprobado', 'M')
            ->distinct()->orderBy('Semestre', 'ASC')->first();

        $semestreoriginalEstudiante = $semestreoriginalEstudiante->Semestre ?: '2017-1';

        $ciclo_maximo = Semestre::select('Semestre')->where('Semestre', '>=', $semestreoriginalEstudiante)
            ->where('Semestre', 'NOT LIKE', '%-0')->where('Semestre', '<', '2017-1')->where('Activo', 1)->distinct()->count();

        $boleta_matricula = Boleta::where('alumno', $alumno->getId())->where('semestre', '2017-1')->where('tipo', 'M')->first();
        $boletas_creditos = Boleta::where('alumno', $alumno->getId())->where('semestre', '2017-1')->where('tipo', 'C')->get();

        if ($alumno->matricula_especial) {
            return view('app.alumno.matricula.create_alt',
                compact('cursos', 'alumno', 'ciclo_maximo', 'boleta_matricula', 'boletas_creditos'));
        }

        return view('app.alumno.matricula.create',
            compact('cursos', 'alumno', 'ciclo_maximo', 'boleta_matricula', 'boletas_creditos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store2(PreMatriculaRequest $request, Alumno $alumno)
    {

        $prematricula = PreMatricula::where([
            'Alumno' => $alumno->getId(),
            'Escuela' => $alumno->Escuela,
            'Semestre' => config('settings')->semestre,
        ])->first()->update([
            'aviso' => 1
        ]);

        DetallePreMatricula::where([
            'Alumno' => $alumno->getId(),
            'Escuela' => $alumno->Escuela,
            'Semestre' => config('settings')->semestre,
        ])->delete();
        foreach ($request->get('cursos_pendientes') as $curso) {

            $curso['Alumno'] = $alumno->getId();
            $curso['Escuela'] = $alumno->Escuela;
            $curso['Semestre'] = config('settings')->semestre;
            $curso['tipo'] = 'Pendiente';
            //  dd($curso);
            DetallePreMatricula::create($curso);
        }
        foreach ($request->get('cursos_actuales') as $curso) {
            $curso['Alumno'] = $alumno->getId();
            $curso['Escuela'] = $alumno->Escuela;
            $curso['Semestre'] = config('settings')->semestre;
            $curso['tipo'] = 'Actual';
            DetallePreMatricula::create($curso);
        }

    }

    public function store(Alumno $alumno, MatriculaRequest $request)
    {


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
            'Semestre' => '2017-1',
            'TipoAprobado' => 'M',
            'Vez' => $request->get('veces') + 1,
            'Promedio' => 0,
            'PromedioAntes' => 0,
            'UsuarioRegistro' => user()->getId(),
            'Aplazado' => 'NP',
            'EsAplazado' => 0,
            'Observaciones' => 'Preinscripcion 2017-1'
        ]);

        return response([
            'rendimiento' => $rendimiento->Rendimiento
        ], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param Alumno $alumno
     * @param Semestre $semestre
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Alumno $alumno, $semestre)
    {
        $semestre = Semestre::findOrFail($semestre);

        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }

        $cursos = Rendimiento::where('Alumno', $alumno->getId())->where('Semestre', $semestre->Semestre)
            ->where('TipoAprobado', 'M')->get();


        return PDF::loadView('pages.alumno.prematricula.show', compact('cursos', 'alumno', 'semestre'))->stream();
        // return view('pages.alumno.prematricula.show', compact('cursos', 'alumno', 'semestre'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Alumno $alumno, $id)
    {
        Rendimiento::findOrFail($id)->delete();
    }

    /**
     * @param Alumno $alumno
     * @param $cursos
     * @param $cursos_actuales
     * @return array
     */
    private function getCursos(Alumno $alumno, $cursos, $cursos_actuales)
    {
        $cursos = array_merge($cursos->toArray(), $cursos_actuales->toArray());

        $cursos_pendientes = Curso::where('Escuela', $alumno->Escuela)->where('Curricula', $alumno->Curricula)
            ->whereNotIn('Curso', $cursos)->get();

        $cursos_actuales = Curso::where('Escuela', $alumno->Escuela)->where('Curricula', $alumno->Curricula)
            ->whereIn('Curso', $cursos_actuales)->get();
//dd($cursos_pendientes);
        $cursos_pendientes->map(function ($curso) use ($alumno) {
            $curso->Nombre = utf8_encode($curso->Nombre);
            $curso->Ciclo = utf8_encode($curso->Ciclo);
            $curso->TipoCurso = utf8_encode($curso->TipoCurso);
            $curso->Mascara = utf8_encode($curso->Mascara);
            $curso->Curso = utf8_encode($curso->Curso);
            $curso->ciclo->Ciclo = utf8_encode($curso->ciclo->Ciclo);
            $curso->DocentePrincipal = utf8_encode($curso->DocentePrincipal);
            $curso->DocenteAuxiliar = utf8_encode($curso->DocenteAuxiliar);
            $curso->Sumilla = utf8_encode($curso->Sumilla);
            $curso->valor = $curso->ciclo->Valor;
            $curso->veces = $alumno->rendimientos()->where('Promedio', '<', '11')
                ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')->count();
            $curso->seleccionado = $curso->veces > 0;
            $curso->bloqueado = $curso->veces > 0;
            return $curso;
        });
        //  dd($cursos_pendientes->toJson());
        $minimo = 12;
        foreach ($cursos_pendientes as $min) {
            if ($min->valor != 0 && $min->TipoCurso == 'O') {
                if ($min->valor < $minimo) {
                    $minimo = $min->valor;
                }
            }
        }
        $cursos_pendientes = $cursos_pendientes->filter(function ($curso) use ($minimo) {
            return $curso->valor <= $minimo + 2 || $curso->valor == 13;
        });

        $cursos_actuales->map(function ($curso) use ($alumno) {
            $curso->Nombre = utf8_encode($curso->Nombre);
            $curso->Ciclo = utf8_encode($curso->Ciclo);
            $curso->Mascara = utf8_encode($curso->Mascara);
            $curso->TipoCurso = utf8_encode($curso->TipoCurso);
            $curso->Curso = utf8_encode($curso->Curso);
            $curso->DocentePrincipal = utf8_encode($curso->DocentePrincipal);
            $curso->Sumilla = utf8_encode($curso->Sumilla);
            $curso->DocenteAuxiliar = utf8_encode($curso->DocenteAuxiliar);
            $curso->valor = $curso->ciclo->Valor;
            $curso->veces = $alumno->rendimientos()->where('Promedio', '<', '11')
                ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')->count();
            $curso->seleccionado = 0;
            $curso->bloqueado = 0;
            return $curso;
        });

        return array($cursos_pendientes, $cursos_actuales);
    }
}
