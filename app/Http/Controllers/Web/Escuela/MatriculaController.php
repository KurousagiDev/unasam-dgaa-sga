<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Escuela;
use App\Matricula;
use App\Models\Maestros\Semestre;
use Carbon\Carbon;
use Illuminate\Http\Request;

use DB;
use PDF;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class MatriculaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela)
    {
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();
        return view('app.escuela.matricula.index', compact('escuela', 'semestres'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Escuela $escuela, $semestre, Request $request)
    {
        $this->validate($request, [
            'criterio' => 'required'
        ]);

        $criterio = $request->get('criterio');
        $alumnos = $escuela->lista_alumnos()->select('id', 'Escuela', 'Curricula', 'alumno' )->where('id', 'like', $criterio)->get();

        foreach ($alumnos as $alumno) {
            $alumno->cursos = $alumno->rendimientosSinCurricula($semestre)->get();
            $alumno->cursos->map(function ($curso) use ($alumno, $semestre) {
                $curso->veces = $alumno->rendimientosSinCurricula()->where('Promedio', '<', '11')
                    ->where('Curso', $curso->Curso)->where('Semestre', '>=', '2015-1')
                    ->where('Semestre', '!=', '2017-0')
                    ->where('Semestre', '!=', '2018-0')
                    ->count();
            });

            $alumno->matricula = Matricula::where('alumno', $alumno->getId())->where('semestre', $semestre)->first();
            if (!$alumno->matricula) {
                $alumno->matricula = new Matricula;
                $alumno->matricula->fecha_creacion = $alumno->cursos->first() ? Carbon::parse($alumno->cursos->sortBy('FechaRegistro')->first()->FechaRegistro) : '1900-00-00';
                $alumno->matricula->usuario_creacion = $alumno->cursos->first() ? $alumno->cursos->sortBy('FechaRegistro')->first()->UsuarioRegistro : 'No encontrado';
                $alumno->matricula->usuario_modificacion = '';
                $alumno->matricula->codigo = '-----';
            }

            $alumno->costo_matricula = 30;

            if ($alumno->tipo_matricula == 'extemporanea') {
                $alumno->costo_matricula = 45;
            }
            if ($alumno->tipo_matricula == 'ingresante') {
                $alumno->costo_matricula = 40;
            }

        }

        return PDF::loadView('app.escuela.matricula.show', compact('alumnos', 'semestre', 'escuela'))->stream('Ficha de matricula - ' . $escuela->nombre . '. pdf');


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
