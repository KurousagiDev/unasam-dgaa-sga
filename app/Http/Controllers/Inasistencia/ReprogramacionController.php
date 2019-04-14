<?php

namespace App\Http\Controllers\Inasistencia;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Escuela;
use App\Models\Asistencia\ClaseReprogramada;
use App\Models\Asistencia\Clases;
use App\Models\Asistencia\Sesiones;
use App\Trabajador;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;

class ReprogramacionController extends Controller
{
    use AsignaVariables;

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
        if ($tipo == 'App\CursoProgramado') {
            $curso = CursoProgramado::findOrFail($curso_programado);
            $trabajador = Trabajador::findOrFail($curso->TrabajadorTeoria);
        }
        if ($tipo == 'App\CursoProgramadoGrupo') {
            $curso = CursoProgramadoGrupo::findOrFail($curso_programado);
            $trabajador = Trabajador::findOrFail($curso->Trabajador);
        }
        //   $cronogramas = $curso->sesiones()->with('clases.inasistencias')->get();
        $cronogramas = $trabajador->sesiones()->orderBy('id', 'ASC')->with('curso_programado')->where('semestre', $curso->Semestre)->with('clases.inasistencias')->get();

        $cronogramas = $cronogramas->filter(function ($cronograma) use ($curso) {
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

        $clases->transform(function ($clase) {
            return $clase->sortBy('sesion_id');
        });

        return view('asistencia.docente.clase.index', compact('cronogramas', 'curso', 'trabajador', 'clases', 'tipo', 'curso_programado'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $clase)
    {
        $this->validate($request, [
            'fecha_inicio' => 'required|date',
            'hora_inicio' => 'required',
        ]);
        $clase = Clases::findOrFail($clase);
        $escuela = $clase->sesion->curso_programado->escuela->escuela_id;
        $clase->fecha_inicio = Carbon::parse($clase->fecha_inicio);
        $clase->fecha_fin = Carbon::parse($clase->fecha_fin);
        $semestre = $this->inicializarSemestre($request);
        $numhora = $clase->fecha_fin->diffInHours($clase->fecha_inicio);
        $fecha_inicio = Carbon::parse($request->get('fecha_inicio') . $request->get('hora_inicio'));

        $hora_ini = $fecha_inicio->hour;
        $fecha_inicio_original=$fecha_inicio->toDateTimeString();

        $hora_fin = ($fecha_inicio->addHours($numhora))->hour;

        $dia = $fecha_inicio->dayOfWeek + 1;
        $disponibles = DB::connection('sqlsrv')->select("exec asistencia.cr_mostrar_ambiente_disponible ?,?,?,?,?,?", [$semestre, $escuela,
            $dia, $hora_ini, $hora_fin, $numhora]);

        if ($fecha_inicio->hour < 7 || $fecha_inicio->hour > 21) {
            return back()->with('error', 'La hora debe estar entre las 07:00 y 21:00 horas');
        }
        if ($request->has('ambiente')) {
            $ambiente = $request->get('ambiente');
            if (!in_array($ambiente, collect($disponibles)->pluck('Ambiente')->toArray())) {
                return back()->with('error', 'El ambiente seleccionado no esta disponible');
            }

            $clase->reprogramaciones()->create([
                'fecha_inicio_original' => $clase->fecha_inicio,
                'fecha_fin_original' => $clase->fecha_fin,
                'reprogramador_id' => user()->getId(),
                'reprogramador_type' => get_class(user()),
                'ambiente_original' => $clase->ambiente,
                'estado' => 'PENDIENTE',
                'fecha_inicio' => $fecha_inicio_original,
                'fecha_fin' => Carbon::parse($fecha_inicio_original)->addHours(Carbon::parse($clase->fecha_fin)->diffInHours(Carbon::parse($clase->fecha_inicio)))->toDateTimeString(),
                'ambiente' => $ambiente,
                'escuela_id' => $escuela
            ]);
            return back()->with('guardado', 'Se guardó correctamente');
        } else {
            return back()->with('noguardado', 'Debe seleccionar un ambiente');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $cronograma, $clase)
    {
        $this->validate($request, [
            'fecha_inicio' => 'required|date',
            'hora_inicio' => 'required'
        ]);
        $clase = Clases::findOrFail($clase);
        $clase->fecha_inicio = Carbon::parse($clase->fecha_inicio);
        $clase->fecha_fin = Carbon::parse($clase->fecha_fin);
        $semestre = $this->inicializarSemestre($request);
        $numhora = $clase->fecha_fin->diffInHours($clase->fecha_inicio);

        $fecha_inicio = Carbon::parse($request->get('fecha_inicio') . $request->get('hora_inicio'));
        if ($fecha_inicio < $clase->fecha_fin) {
            return response(['message' => 'Debe escoger una fecha mayor'], 422);
        }

        $dia = $fecha_inicio->dayOfWeek + 1;/*Día que se esta reprogramando*/

        $hora_ini = $fecha_inicio->hour;
        $hora_fin = $fecha_inicio->addHours($numhora)->hour;
        $curso = $clase->sesion->curso_programado;
        $escuela = $curso->escuela->escuela_id;

        $disponibles = DB::connection('sqlsrv')->select("exec asistencia.cr_mostrar_ambiente_disponible ?,?,?,?,?,?", [$semestre, $escuela,
            $dia, $hora_ini, $hora_fin, $numhora]);

        if ($disponibles == null) {
            return response(['message' => 'No hay ambientes disponibles'], 422);
        }

        return $disponibles;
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
        $curso = $clase->sesion->curso_programado;
        $trabajador = $curso->trabajador;

        return view('asistencia.docente.clase.edit', compact('curso', 'trabajador', 'clase'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $clase)
    {
        $reprogramacion = ClaseReprogramada::findOrFail($clase);
        $estado = $request->get('estado');

        if ($reprogramacion->estado != 'PENDIENTE') {
            return back();
        }

        $reprogramacion->clase()->update([
            'fecha_inicio' => $reprogramacion->fecha_inicio,
            'fecha_fin' => $reprogramacion->fecha_fin,
            'ambiente' => $reprogramacion->ambiente
        ]);
        $reprogramacion->update([
            'aprobador_id' => user()->getId(),
            'aprobador_type' => get_class(user()),
            'estado' => $estado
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

    public function verReprogramacion($escuela)
    {
        $escuelas = user()->escuelas;

        foreach ($escuelas as $escuela){
            $escuela->load('reprogramaciones.clase.sesion.curso_programado.trabajador');
        }

        return view('asistencia.dir_escuela.index', compact('escuelas'));
    }
    public function mostrarReprogramacion($curso_programado, $clase, Request $request)
    {
        $clase = Clases::findOrFail($clase);
        $curso = $clase->sesion->curso_programado;
        $trabajador = $curso->trabajador;

        return view('asistencia.docente.clase.ver_reprogramacion', compact('curso', 'trabajador', 'clase'));

    }
}
