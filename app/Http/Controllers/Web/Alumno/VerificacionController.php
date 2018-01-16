<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\Models\Alumno\Matricula;
use App\Models\Maestros\Semestre;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use App\Http\Requests\MatriculaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class VerificacionController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno)
    {
        return view('app.alumno.verificacion.index', compact('alumno'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Alumno $alumno)
    {
        $semestre = config('settings.semestre');

        $cursos = $alumno->rendimientosSinCurriculaSinSemestre()
            ->select('Escuela', 'Curricula', 'Curso', 'Alumno as alumno_id',
                'Semestre as semestre', 'Seccion as seccion', 'Grupo as grupo', 'FechaRegistro as fecha_registro', 'UsuarioRegistro as usuario_registro')
            ->where('Semestre', $semestre)->get();

        $cursos->map(function ($curso) use ($alumno) {
            $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                    ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')
                    ->where('Semestre', '!=', '2017-0')
                    ->where('Semestre', '<', $curso->semestre)
                    ->count() + 1;
            $curso->fecha_registro = Carbon::parse($curso->fecha_registro)->format('d/m/Y H:m:i');
            $curso->nombre = utf8_encode($curso->curso ? $curso->curso->Nombre : '--');
            $curso->ciclo = utf8_encode($curso->curso ? $curso->curso->Ciclo : '--');
            $curso->creditos = $curso->curso ? $curso->curso->NumeroCreditos : '--';
            unset($curso->curso);
            return $curso;
        });

        return view('app.alumno.verificacion.create', compact('cursos', 'alumno', 'semestre'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Alumno $alumno, Request $request)
    {
        $alumno->matriculas()->create([
            'verificador_id' => user()->getId(),
            'verificador_type' => get_class(user()),
            'verificado' => true,
            'fecha_verificacion' => Carbon::now(),
            'semestre' => '2017-2'
        ]);

        return redirect('/');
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
}
