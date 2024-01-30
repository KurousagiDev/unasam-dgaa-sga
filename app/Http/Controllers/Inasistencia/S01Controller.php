<?php

namespace App\Http\Controllers\Inasistencia;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Models\Asistencia\Clase;
use App\Models\Asistencia\Clases;
use App\Trabajador;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PDF;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class S01Controller extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($curso_programado, Request $request)
    {
        $this->validate($request, [
            'tipo' => 'required'
        ]);

        $tipo = $request->get('tipo');
        if ($tipo == 'App\CursoProgramado') {
            $curso = CursoProgramado::findOrFail($curso_programado);
            $trabajador = Trabajador::findOrFail($curso->TrabajadorTeoria);
        }
        if ($tipo == 'App\CursoProgramadoGrupo') {
            $curso = CursoProgramadoGrupo::findOrFail($curso_programado);
            $trabajador = Trabajador::findOrFail($curso->Trabajador);
        }
        $cronogramas = $trabajador->sesiones()->orderBy('id','ASC')->with('curso_programado')->where('semestre', $curso->Semestre)->with('clases.inasistencias')->get();
        $cronogramas = $cronogramas->filter(function ($cronograma) use ($curso) {
           // dd($cronograma);
            $curso_igual = $cronograma->curso_programado->datoscurso->id == $curso->datoscurso->id;
            $seccion_igual = $cronograma->curso_programado->Seccion == $curso->Seccion;
            return $curso_igual && $seccion_igual;
        });
        $clases = collect();
        foreach ($cronogramas as $cronograma) {
            foreach ($cronograma->clases as $clase) {
                $clase->curso_programado = $clase->sesion->curso_programado;
                $clase->sesion = $cronograma->numero_sesion;
                $clase->orden = $cronograma->clases->count() * $clase->numero_semana + $cronograma->numero_sesion;
                $clase->horas = $cronograma->numero_horas;

                $clases->push($clase);
            }
        }

        $clases = $clases->sortBy('numero_semana');


        $clases = $clases->groupBy('numero_semana');

        $clases->transform(function($clase){
            return $clase->sortBy('sesion_id');
        });

        Carbon::setLocale('es');
        Carbon::setUTF8(true);
        setlocale(LC_TIME, 'es_ES');


        if ($request->has('pdf')) {
            return PDF::loadView('asistencia.docente.reportes.s01_print', compact('cronogramas', 'curso', 'trabajador', 'clases'))
                ->stream('Formato S01.pdf');
        }
        return view('asistencia.docente.reportes.s01', compact('cronogramas', 'curso', 'trabajador', 'clases', 'tipo', 'curso_programado'));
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
    public function update(Request $request, $curso_programado, $clase)
    {
        $clase=Clases::findOrFail($clase);


        if($request->has('tema_programado')){
            $tema_programado=$request->get('tema_programado');

            $clase->update(['tema'=>decode($tema_programado),'tema_programado'=>decode($tema_programado)]);
            return back()->with('mensaje','Tema guardado');

        }else{
            return back()->with('mensaje1','NO SE PUDO GUARDAR EL TEMA');
        }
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
