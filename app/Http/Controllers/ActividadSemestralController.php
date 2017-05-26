<?php

namespace App\Http\Controllers;

use App\ActividadSemestral;
use App\Curso;
use PDF;
use DB;
use App\CursoProgramado;
use App\Trabajador;
use Illuminate\Http\Request;

use App\Http\Requests;

class ActividadSemestralController extends Controller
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
     * @param Trabajador $trabajador
     * @return \Illuminate\Http\Response
     */
    public function create(Trabajador $trabajador)
    {
        $cursos = collect(DB::connection('sqlsrv')->select('kw_docente_carga_horas_reales ?,?,?,?,?,?', array('01', $trabajador->DepartamentoAcademico,
            config('settings')->semestre, 'C', $trabajador->Trabajador, 'N')));
        //  dd($cursos);

        $cargas = CursoProgramado::where('TrabajadorTeoria', $trabajador->Trabajador)->where('Semestre', config('settings')->semestre)
            ->whereIn('tipo', ['N', 'P'])
            ->get();

        $cargas->map(function ($curso) {
            return $curso->datoscurso;
        });
        $cargas = $cargas->pluck('datoscurso');

        if (request()->has('ajax')) {
            //dd(ActividadSemestral::where('trabajador_id', $trabajador->getId())->get());
            return ActividadSemestral::where('trabajador_id', $trabajador->getId())->first();
        }
        return view('pages.trabajador.actividad_semestral.create', compact('trabajador', 'cursos', 'actividades', 'cargas'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Trabajador $trabajador, Request $request)
    {
        ActividadSemestral::where('trabajador_id', $trabajador->getId())->delete();
        ActividadSemestral::create([
            'trabajador_id' => $trabajador->getId(),
            'semestre' => '2017-1',
            'contenido' => json_encode($request->all()),
        ]);

        return 'Correcto';
    }

    /**
     * Display the specified resource.
     *
     * @param Trabajador $trabajador
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Trabajador $trabajador, $id)
    {
        $actividad_semestre = ActividadSemestral::where('trabajador_id', $trabajador->getId())->firstOrFail();

        $cursos = collect(DB::connection('sqlsrv')->select('spIT_CAReporteCarga ?,?,?,?,?,?', array('01', $trabajador->DepartamentoAcademico,
            config('settings')->semestre, 'C', $trabajador->Trabajador, 'N')));

        $cargas = CursoProgramado::where('TrabajadorTeoria', $trabajador->Trabajador)->where('Semestre', config('settings')->semestre)
            ->whereIn('tipo', ['N', 'P'])
            ->get();

        $cargas->map(function ($curso) {
            return $curso->datoscurso;
        });

        $cargas = $cargas->pluck('datoscurso');
        $actividad_semestre = collect(json_decode($actividad_semestre->contenido));

        $actividad_semestre = $actividad_semestre['actividad'];
        if(guard()=='admin'){
            //dd(isset($actividad_semestre->proyeccion)?'A':'B');
        }
        $horas = 0;
        foreach ($actividad_semestre->horas as $hora) {
            $horas = $horas + $hora;
        }
        if (request()->has('ajax')) {
            return ActividadSemestral::findOrFail($id);
        }
        return PDF::loadView('pages.trabajador.actividad_semestral.show', compact('trabajador', 'cursos', 'actividades', 'cargas', 'horas', 'actividad_semestre'))->stream();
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
