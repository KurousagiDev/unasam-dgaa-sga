<?php

namespace App\Http\Controllers\Inasistencia;

use App\Alumno;
use App\Curso;
use App\Escuela;
use App\Models\Asistencia\Clases;
use App\Models\Asistencia\Inasistencias;
use App\Rendimiento;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Trabajador;
use Illuminate\Support\Facades\DB;
use PDF;


use App\Http\Requests;
use App\Http\Controllers\Controller;

class S03Controller extends Controller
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

        abort(403, 'No se puede obtener este reporte');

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
        foreach ($clases_flat as $clase_flat) {
            if (!$clase_flat->asistencias->isEmpty()) {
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
        Inasistencias::findOrFail($id)->delete();
    }
    public function mostrar($curso, Request $request)
    {
        // reporte de inasistencias por alumno

        if (!user()->administrador()) {
            //abort(403, 'No se puede obtener este reporte');
        }

        $seccion = $request->get('seccion');

        $curricula = $request->get('curricula');
        $escuela_id = $request->get('escuela');
        $semestre = $request->get('semestre');
        $nombre_curso = Curso::where('Escuela', $escuela_id)->where('Curricula', $curricula)->where('Curso', $curso)->firstOrFail();

        $nombre_esc = Escuela::findOrFail($escuela_id);
        $grupo = $request->get('grupo');

        $num_semana = Clases::select('clases.numero_semana')->join('asistencia.sesiones', 'clases.sesion_id', '=', 'sesiones.id')
            ->where('Semestre', $semestre)->groupBy('clases.numero_semana')->orderBy('clases.numero_semana')->get();

        $alumnos = Rendimiento::select('Rendimiento.Rendimiento', 'Alumno.Alumno', 'Alumno.NombreCompleto')
            ->where('Rendimiento.Semestre', $semestre)
            ->where('Rendimiento.Curso', $curso)
            ->where('Rendimiento.Seccion', $seccion)
            ->where('Rendimiento.Curricula', $curricula)
            ->where('Rendimiento.Sede', '01')
            ->where('Rendimiento.Escuela', $escuela_id)
            ->where('Rendimiento.grupo', $grupo)
            ->where('Rendimiento.TipoAprobado', 'M')
            ->join('alumno', 'rendimiento.alumno', '=', 'alumno.alumno')->orderBy('Alumno.NombreCompleto', 'ASC')->get();
        $alumnos = collect($alumnos);

        foreach ($alumnos as $rendimiento) {
            if ($request->has('alt')) {
                $rendimiento->sesiones = collect(DB::connection('sqlsrv')->select("exec asistencia.usako_num_sesiones ?", [$rendimiento->Rendimiento]));
                $rendimiento->inasistencias = collect(DB::connection('sqlsrv')->select("exec asistencia.kw_inasistencia_por_estudiante_por_clase ?", [$rendimiento->Rendimiento]));
            } else {
                $rendimiento->sesiones = collect(DB::connection('sqlsrv')->select("exec asistencia.ck_num_sesiones ?", [$rendimiento->Rendimiento]));
                $rendimiento->inasistencias = collect(DB::connection('sqlsrv')->select("exec asistencia.ck_inasistencia_por_estudiante_por_clase ?,?", [$rendimiento->Alumno, $semestre]));
            
            }
            $rendimiento->clasesdictadas = $rendimiento->inasistencias->whereLoose('Rendimiento', $rendimiento->Rendimiento)->whereInLoose('estado', ['P', 'A'])->count();

            /*$rendimiento->clase_id=Clases::lists('id')->where('numero_semana',$num_semana)->where('sesion_id',$rendimiento->sesiones->id)->all();

            */
        }


        if ($request->has('alt')) {
            $total_clases = (count($alumnos->first()->sesiones));
        } else {
            $total_clases = ($num_semana->count()) * (count($alumnos->first()->sesiones));
        }

        $trabajador = CursoProgramado::select('TrabajadorTeoria')->where('CursoProgramado.Semestre', $semestre)->where('CursoProgramado.Curso', $curso)->where('CursoProgramado.Seccion', $seccion)->where('CursoProgramado.Curricula', $curricula)->where('CursoProgramado.Sede', '01')->where('CursoProgramado.Escuela', $escuela_id)->first();

        if ($request->has('pdf')) {
            return PDF::Loadview(
                'asistencia.docente.reportes.s03_print',
                compact('alumnos', 'num_semana', 'trabajador', 'nombre_curso', 'total_clases', 'nombre_esc', 'curso', 'seccion', 'curricula', 'semestre')
            )
                ->setOrientation('landscape')
                ->stream('Reporte S03.pdf');
        }

        if ($request->has('alt')) {

            return view(
                'asistencia.docente.reportes.s03',
                compact('alumnos', 'num_semana', 'trabajador', 'nombre_curso', 'total_clases', 'nombre_esc', 'curso', 'seccion', 'curricula', 'semestre', 'grupo')
            );
        } else {

            return view(
                'asistencia.docente.reportes.s03_backup',
                compact('alumnos', 'num_semana', 'trabajador', 'nombre_curso', 'total_clases', 'nombre_esc', 'curso', 'seccion', 'curricula', 'semestre', 'grupo')
            );
        }
    }



    public function ant_s03($curso, Request $request)
    {

        $seccion = $request->get('seccion');
        $curricula = $request->get('curricula');
        $escuela_id = $request->get('escuela');
        $semestre = $request->get('semestre');
        $nombre_curso = Curso::findOrFail($curso);
        $datos_curso = Curso::where('Curso', $nombre_curso->Curso)->where('Escuela', $escuela_id)->where('Curricula', $curricula)->first();
        $nombre_esc = Escuela::findOrFail($escuela_id);
        $tipo = $request->get('tipo');
        $trabajador = $request->get('trabajador');

        if ($request->get('tipo_integracion') == 'H') {
            DB::connection('sqlsrv')->update("exec asistencia.cr_llenar_datos_curso_hijo ?,?,?,?,?,?", [
                $semestre,
                $escuela_id,
                $curricula,
                $nombre_curso->Curso,
                $seccion,
                $trabajador
            ]);
        }

        if ($tipo == 'App\CursoProgramado')
            $grupo = CursoProgramadoGrupo::where('Sede', '01')->where('Escuela', $escuela_id)->where('Curricula', $curricula)
                ->where('Curso', $nombre_curso->Curso)->where('Semestre', $semestre)->where('Seccion', $seccion)->get();

        if ($tipo == 'App\CursoProgramadoGrupo')
            $grupo = CursoProgramadoGrupo::where('Sede', '01')->where('Escuela', $escuela_id)->where('Curricula', $curricula)
                ->where('Curso', $nombre_curso->Curso)->where('Semestre', $semestre)->where('Seccion', $seccion)
                ->where('Trabajador', $trabajador)->get();

        return view(
            'asistencia.docente.reportes.ant_s03',
            compact('grupo', 'datos_curso', 'nombre_esc')
        );
    }
}
