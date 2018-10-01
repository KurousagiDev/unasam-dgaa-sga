<?php

namespace App\Http\Controllers\Asistencia;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Models\Asistencia\Clases;
use App\Trabajador;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ReprogramacionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Trabajador $trabajador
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
                $clase->reprogramable = false;
                if (Carbon::parse($clase->fechafin)->isPast()) {
                    $clase->reprogramable = true;
                }
                $clases->push($clase);
            }
        }

        $clases = $clases->sortBy('orden');
        $clases = $clases->groupBy('numero_semana');

        return view('asistencia.docente.clase.index', compact('cronogramas', 'curso', 'trabajador', 'clases', 'tipo', 'curso_programado'));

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
     * @param Trabajador $trabajador
     * @param Clases $clase
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit($curso_programado, $clase, Request $request)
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
        return view('asistencia.docente.clase.edit', compact('curso', 'trabajador', 'clase'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $cronograma, $clase)
    {
        $clase = Clases::findOrFail($clase);
        $fecha_inicio = Carbon::parse($request->get('fecha_inicio') . $request->get('hora_inicio'));
        $clase->update([
            'fechaini' => $fecha_inicio->toDateTimeString(),
            'fechafin' => $fecha_inicio->addHours($clase->cronograma->numero_horas)->toDateTimeString(),
            'estado' => 'REPROGRAMADO'
        ]);

        return back();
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
