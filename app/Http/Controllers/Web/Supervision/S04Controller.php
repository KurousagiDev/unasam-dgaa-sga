<?php

namespace App\Http\Controllers\Web\Supervision;

use App\Escuela;
use App\Trabajador;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use PDF;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class S04Controller extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $docentes_teoria = $escuela->cursos_programados()->select('TrabajadorTeoria')->where('semestre', $semestre)->distinct('TrabajadorTeoria')->pluck('TrabajadorTeoria');
        $docentes_practica = $escuela->cursos_programados_grupo()->select('Trabajador')->where('semestre', $semestre)->distinct('Trabajador')->pluck('Trabajador');
        $docentes = $docentes_teoria->merge($docentes_practica)->unique();

        $docentes = Trabajador::select('NombreCompleto as nombres', 'Trabajador as id', 'DepartamentoAcademico', 'Condicion', 'Dedicacion', 'CargoAdministrativo', 'Categoria')
            ->with('departamento', 'condicion', 'categoria', 'cargo', 'dedicacion')->whereIn('Trabajador', $docentes->all())->get();

        $docentes =  $docentes->each(function($docente){
            $docente->nombres = utf8_encode($docente->nombres);
            $docente->id = utf8_encode($docente->id);

            return $docente;
        });

        dd($docentes->first()->toArray());
        return view('supervisiones.s04.index', compact('supervisiones'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $docentes_teoria = $escuela->cursos_programados()->select('TrabajadorTeoria')->where('semestre', $semestre)->distinct('TrabajadorTeoria')->pluck('TrabajadorTeoria');
        $docentes_practica = $escuela->cursos_programados_grupo()->select('Trabajador')->where('semestre', $semestre)->distinct('Trabajador')->pluck('Trabajador');
        $docentes = $docentes_teoria->merge($docentes_practica)->unique();

        $docentes = Trabajador::select('NombreCompleto as nombres', 'Trabajador as id')->whereIn('Trabajador', $docentes->all())->get();

        return view('supervisiones.s04.create', compact('docentes','escuela'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {


    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy()
    {

    }
}
