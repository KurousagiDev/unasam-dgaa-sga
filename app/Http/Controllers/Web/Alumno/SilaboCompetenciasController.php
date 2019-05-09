<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\CursoProgramado;
use App\Formula;
use Illuminate\Http\Request;

use PDF;
use App\Http\Controllers\Controller;

class SilaboCompetenciasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
    public function show(Alumno $alumno, $curso_programado, Request $request)
    {
        $curso_programado = CursoProgramado::findOrFail($curso_programado);
        $silabo = $curso_programado->silaboCompetencia;
        $rendimiento = $alumno->rendimientos()
            ->where('Semestre', $curso_programado->Semestre)
            ->where('Curso', $curso_programado->Curso)
            ->where('Escuela', $curso_programado->Escuela)
            ->where('Curricula', $curso_programado->Curricula)
            ->where('Seccion', $curso_programado->Seccion)
            ->get();
        if ($rendimiento->count() == 0) {
            abort(403, 'Este sílabo no está asignado al alumno');
        }
        $formulas = $silabo->curso_programado->formulas()->where('variable_id', 0)->get();
        $formulas->map(function ($formula) {
            $formula->detalle = Formula::where('variable_id', $formula->id)->where('tipo', 1)->get();
            return $formula;
        });

        if ($request->has('pdf')) {
            return PDF::loadView('app.alumno.silabo.print', compact('alumno', 'silabo', 'formulas'))
                ->setOption('enable-javascript', true)
                ->setOption('javascript-delay', 2500)
                ->setPaper('A4')
                ->setOption('no-stop-slow-scripts', true)
                ->stream('Silabo - ' . $curso_programado->datoscurso->Nombre . ' - ' . $curso_programado->Semestre . '.pdf');
        }
        return view('app.alumno.silabo.show', compact('alumno', 'silabo', 'formulas'));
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
