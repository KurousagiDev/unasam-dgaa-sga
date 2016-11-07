<?php

namespace App\Http\Controllers;

use App\DetallePreMatricula;
use App\PreMatricula;
use App\Curso;
use App\Http\Requests\PreMatriculaRequest;
use Illuminate\Http\Request;
use DB;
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
    public function create(Alumno $alumno, PreMatriculaRequest $request)
    {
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
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(PreMatriculaRequest $request, Alumno $alumno)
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

        $cursos = Rendimiento::where('Alumno', $alumno->id)->where('Semestre', $semestre->Semestre)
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
    public function destroy($id)
    {
        //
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
