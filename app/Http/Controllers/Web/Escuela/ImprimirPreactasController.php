<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Curso;
use App\CursoProgramado;
use App\Escuela;
use App\Rendimiento;
use App\Trabajador;
use PDF;

use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ImprimirPreactasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings.semestre');
        $cursos = Curso::programados($semestre)->where('Curso.Escuela', $escuela->getId())->orderBy('Nombre', 'Asc')->get();
        $trabajadores = Trabajador::select('Trabajador', 'NombreCompleto')->whereIn('Trabajador', $cursos->unique('TrabajadorTeoria')->pluck('TrabajadorTeoria'))->get();
        $cursos->map(function ($curso) use ($trabajadores) {
            $curso->nombre = utf8_encode($curso->nombre);
            $trabajador = $trabajadores->where('Trabajador', $curso->TrabajadorTeoria)->first() ? $trabajadores->where('Trabajador', $curso->TrabajadorTeoria)->first()->NombreCompleto : '--';
            $curso->docente = utf8_encode($trabajador);
            return $curso;
        });


        return view('app.escuela.impresion_preactas.index', compact('escuela', 'semestre', 'cursos'));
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
    public function show(Escuela $escuela, $curso)
    {
        $curso = CursoProgramado::findOrFail($curso);
        $alumnos = Rendimiento::select('Rendimiento.Alumno as alumno', 'Alumno.NombreCompleto as nombres')
            ->conAlumnos($curso)->get();
        $docente = Trabajador::findOrFail($curso->TrabajadorTeoria);

        return PDF::loadView('app.escuela.impresion_preactas.show', compact('alumnos', 'curso', 'docente', 'escuela'))->setOrientation('landscape')
            ->stream('Preacta - formato clásico - ' . $curso->datoscurso->Nombre . ' - ' . $curso->Seccion . ' . pdf');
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
