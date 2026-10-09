<?php

namespace App\Http\Controllers\Inasistencia;

use App\Models\Asistencia\Clases;
use App\Models\Asistencia\Sesiones;
use App\Traits\AsignaVariables;
use BaconQrCode\Common\ReedSolomonCodec;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Trabajador;
use DB;
use PDF;


use App\Http\Requests;
use App\Http\Controllers\Controller;

class S02Controller extends Controller
{
    use AsignaVariables;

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
        //dd($clases);

        if ($request->has('pdf')) {
           // return view('asistencia.docente.reportes.s02_index_print', compact('cronogramas', 'curso', 'trabajador', 'clases', 'tipo', 'curso_programado'));
            
            return PDF::loadView('asistencia.docente.reportes.s02_index_print', compact('cronogramas', 'curso', 'trabajador', 'clases', 'tipo', 'curso_programado'))
                ->setPaper('A4')->stream('S02 ' . $curso->TrabajadorTeoria . ' - '.$curso->escuela->nombre. ' - ' . $curso->datoscurso->Nombre . ', Sección ' . $curso->Seccion .'.pdf');
        }
        if ($request->has('todo')) {

            return PDF::loadView('asistencia.docente.reportes.s02_print_all', compact('cronogramas', 'curso', 'trabajador', 'clase', 'tipo', 'curso_programado'))
                ->stream('Formatos S023.pdf');

        }

        if ($request->has('asist')) {
            return view('asistencia.docente.reportes.s02_asis', compact('cronogramas', 'curso', 'trabajador', 'clases', 'tipo', 'curso_programado'));
        }
        return view('asistencia.docente.reportes.s02', compact('cronogramas', 'curso', 'trabajador', 'clases', 'tipo', 'curso_programado'));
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

        $curso = $clase->sesion->curso_programado;
        $clase->load('inasistencias');
        $trabajador = $curso->trabajador;

        $alumnos = $curso->joinRendimientos()->joinAlumno()->filtrarCursoProgramado()
            ->select('Rendimiento.Alumno as codigo', 'Alumno.NombreCompleto as alumno')
            ->where('TipoAprobado', 'M')->orderBy('Alumno.NombreCompleto', 'asc')->get();

        $alumnos->map(function ($alumno) use ($clase) {
            $alumno->asistio = $clase->inasistencias->where('alumno_id', $alumno->codigo)->first() ? true : false;

            return $alumno;
        });

        $alumnos = $this->convierteConsultaAObjeto($alumnos->toArray());

        $asistentes=count($alumnos) - $alumnos->WhereLoose('asistio',true)->count();
        if ($request->has('pdf')) {
            $alumnos = $alumnos->chunk(30);
            return PDF::loadView('asistencia.docente.reportes.s02_print', compact('curso', 'trabajador', 'clase', 'tipo', 'curso_programado', 'alumnos','asistentes'))
                ->stream('Formato S02.pdf');
        }

        return view('asistencia.docente.reportes.s02_show', compact('curso', 'trabajador', 'clase', 'tipo', 'curso_programado', 'alumnos'));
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

    public function regularizar($curso_programado, Request $request)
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
        $cronogramas = $trabajador->sesiones()->orderBy('id', 'ASC')->with('curso_programado')
            ->where('semestre', $curso->Semestre)->with('clases.inasistencias')->get();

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

        $fecha_inicio_default = $this->fechaInicioDuracion($curso->Semestre);
        $tiene_sesiones = Sesiones::where('semestre', $curso->Semestre)
            ->where('curso_programado_id', $curso_programado)
            ->where('curso_programado_type', $tipo)
            ->exists();

        return view('asistencia.docente.reportes.regularizar', compact(
            'cronogramas',
            'curso',
            'trabajador',
            'clases',
            'tipo',
            'curso_programado',
            'fecha_inicio_default',
            'tiene_sesiones'
        ));
    }

    public function s02_padre($curso_programado, $clase_id, Request $request)
    {
        $clase = Clases::findOrFail($clase_id);
        $tipo = $clase->TipoHora;
        $tipoc = $request->get('tipo');
        $curso_programado_id = $request->get('curso_programado_id');
        $curso_programado_type = $request->get('curso_programado_type');
        $curso = $clase->sesion->curso_programado;
        $clase->load('inasistencias');
        $trabajador = $curso->trabajador;

        $alumnos = DB::connection('sqlsrv')->select("exec asistencia.kv_Listar_alumnos_ahora ?,?,?,?",
            [$curso_programado_id, $curso_programado_type, $clase_id, $tipoc]);

        $alumnos = collect($alumnos);
        $alumnos = $this->convierteConsultaAObjeto($alumnos->toArray());
        $alumnos->map(function ($alumno) use ($clase) {
            $alumno->asistio = $clase->inasistencias->where('alumno_id', $alumno->alumno->codigo)->first() ? true : false;
            return $alumno;
        });
        if ($request->has('pdf')) {
            return PDF::loadView('asistencia.docente.reportes.s02_padre_print', compact('curso', 'trabajador', 'clase', 'tipo', 'curso_programado', 'alumnos'))
                ->stream('Formato S02.pdf');
        }

        return view('asistencia.docente.reportes.s02_padre', compact('curso', 'trabajador', 'clase', 'tipo', 'curso_programado', 'alumnos'));
    }

    public function s02_all($curso_programado, Request $request)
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
        };

        $tipoc = $cronogramas->first()->curso_programado->tipo;


        foreach ($clases as $clase) {
            $alumnos = DB::connection('sqlsrv')->select("exec asistencia.kv_Listar_alumnos_ahora ?,?,?,?",
                [$cronogramas->first()->curso_programado->getId(), get_class($cronogramas->first()->curso_programado), $cronogramas->first()->clases->first()->id, $tipoc]);

            $alumnos = collect($alumnos);
            $alumnos = $this->convierteConsultaAObjeto($alumnos->toArray());

            $clase->load('inasistencias');
            $trabajador = $curso->trabajador;
            $clase->alumnos = $alumnos;
            $clase->alumnos->map(function ($alumno) use ($clase) {
            $clase->asistentes=count($clase->alumnos) - $clase->alumnos->WhereLoose('asistio',true)->count();
                $alumno->asistio = $clase->inasistencias->whereLoose('alumno_id', $alumno->alumno->codigo)->first() ? true : false;

                return $alumno;
            });
            $clase->alumnos = $clase->alumnos->chunk(30);
        }
        return PDF::loadView('asistencia.docente.reportes.s02_print_all', compact('cronogramas', 'curso', 'trabajador', 'clases', 'tipo', 'curso_programado', 'alumnos'))
            ->stream('Formatos S02 ' . $curso->TrabajadorTeoria . ' - '.$curso->escuela->nombre. ' - ' . $curso->datoscurso->Nombre . ', Sección ' . $curso->Seccion .'.pdf');

    }
}
