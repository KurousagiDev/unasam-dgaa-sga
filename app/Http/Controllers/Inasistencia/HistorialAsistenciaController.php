<?php

namespace App\Http\Controllers\Inasistencia;

use App\Alumno;
use App\Models\Asistencia\Clases;
use Illuminate\Http\Request;
use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Trabajador;
use PDF;


use App\Http\Requests;
use App\Http\Controllers\Controller;

class HistorialAsistenciaController extends Controller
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
        if ($tipo == 'T') {
            $curso = CursoProgramado::findOrFail($curso_programado);
            $trabajador = Trabajador::findOrFail($curso->TrabajadorTeoria);
        }
        if ($tipo == 'P') {
            $curso = CursoProgramadoGrupo::findOrFail($curso_programado);
            $trabajador = Trabajador::findOrFail($curso->Trabajador);
        }
        $cronogramas = $curso->cronogramas()->with('clases.asistencias')->get();
        $clases = collect();
        foreach ($cronogramas as $cronograma) {
            foreach ($cronograma->clases as $clase) {
                $clase->sesion = $cronograma->numero_sesion;
                $clase->orden = $cronograma->clases->count() * $clase->numero_semana + $cronograma->numero_sesion;
                $clase->horas = $cronograma->numero_horas;
                $clases->push($clase);
            }
        }
        $clases = $clases->sortBy('orden');
        $clases = $clases->groupBy('numero_semana');

        $clases_flat = $clases->flatten();

        $asistencias = [];
        foreach ($clases_flat as $clase_flat){
            if(!$clase_flat->asistencias->isEmpty()){
                $asistencias = $clase_flat->asistencias->pluck('alumno');
            }
        }

        $alumnos = Alumno::whereIn('alumno', $asistencias)->orderBy('NombreCompleto')->get();

        if ($request->has('pdf')) {
            return PDF::loadView('asistencia.docente.reportes.s03_print', compact('cronogramas', 'curso', 'trabajador', 'clases', 'tipo', 'curso_programado', 'alumnos'))
                ->setPaper('A3')->setOrientation('landscape')->stream('Formato S01.pdf');
        }
        return view('asistencia.docente.reportes.s03', compact('cronogramas', 'curso', 'trabajador', 'clases', 'tipo', 'curso_programado', 'alumnos'));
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
    public function show($curso_programado, $clase, Request $request)
    {
        $clase = Clases::findOrFail($clase);
        $tipo = $clase->TipoHora;

        if ($tipo == 'T') {
            $curso = CursoProgramado::findOrFail($clase->cronograma->CursoProgramado);
            $trabajador = Trabajador::findOrFail($curso->TrabajadorTeoria);
        }
        if ($tipo == 'P') {
            $curso = CursoProgramadoGrupo::findOrFail($clase->cronograma->CursoProgramadoGrupo);
            $trabajador = Trabajador::findOrFail($curso->Trabajador);
        }
        $clase->load('asistencias.datosalumno');
        if ($request->has('pdf')) {
            return PDF::loadView('asistencia.docente.reportes.s02_print', compact('curso', 'trabajador', 'clase', 'tipo', 'curso_programado'))
                ->stream('Formato S02.pdf');
        }
        return view('asistencia.docente.reportes.s02_show', compact('curso', 'trabajador', 'clase', 'tipo', 'curso_programado'));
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
