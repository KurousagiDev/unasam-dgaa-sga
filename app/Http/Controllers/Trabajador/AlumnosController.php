<?php

namespace App\Http\Controllers\Trabajador;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Escuela;
use App\Rendimiento;
use App\Semestre;
use App\Trabajador;
use App\Traits\AsignaVariables;
use DB;
use PDF;
use App\Http\Requests\TrabajadorRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AlumnosController extends Controller
{

    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador, Request $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $semestre = Semestre::findOrFail($semestre);

        $sede = '01';
        $cursos_teoria = DB::connection('sqlsrv')->select('EXEC kw_lista_cursos_docente_teoria ?,?,?', [$trabajador->Trabajador, $semestre->Semestre, $sede]);
        $cursos_practica = DB::connection('sqlsrv')->select('EXEC kw_lista_cursos_docente_practica ?,?,?', [$trabajador->Trabajador, $semestre->Semestre, $sede]);

        return view('app.trabajador.alumnos.index', compact('cursos_teoria', 'cursos_practica', 'trabajador', 'semestre'));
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
    public function show(Trabajador $trabajador, $curso_programado, Request $request)
    {

        $tipo = $request->has('tipo') ? $request->get('tipo') : 'T';

        if ($tipo == 'T')
            $curso_programado = CursoProgramado::findOrFail($curso_programado);
        if ($tipo == 'P')
            $curso_programado = CursoProgramadoGrupo::findOrFail($curso_programado);

        $query = Rendimiento::select('Rendimiento.Alumno', 'Alumno.NombreCompleto', 'Rendimiento.Vez')
            ->conAlumnos($curso_programado);

        if ($tipo == 'P') {
            $query = $query->where('Rendimiento.Grupo', $curso_programado->Grupo);
        }
        $alumnos = $query->get();

        $alumnos->map(function ($alumno) use ($request, $curso_programado) {
            $alumno->veces = Rendimiento::where('Alumno', $alumno->Alumno)->where('Escuela', $curso_programado->Escuela)
                ->where('Curso', $curso_programado->Curso)->where('Semestre', '>=', '2015-1')
                ->where('Semestre', '!=', '2017-0')->where('Semestre', '!=', '2018-0')->where('Semestre', '!=', '2019-0')->where('Promedio', '<', '11')
                ->where('Semestre', '<', $curso_programado->Semestre)->count();
            return $alumno;
        });

        $escuela = Escuela::findOrFail($curso_programado->Escuela);

        if ($request->has('pdf')) {
            if (user()->administrador()) {
                if ($tipo == 'T' && $curso_programado->tipo == 'P') {
                    $hijos = DB::connection('sqlsrv')->select('EXEC sga.kw_integracion_obtener_hijos ?', [$curso_programado->CursoProgramado]);
                    $hijos = $this->convierteConsultaAObjeto($hijos);
                    foreach ($hijos as $hijo) {
                        $hijo->alumnos = Rendimiento::select('Rendimiento.Alumno', 'Alumno.NombreCompleto', 'Rendimiento.Vez')
                            ->conAlumnos($hijo->hijo->curso_programado_id)->get();

                        $hijo->alumnos->map(function ($alumno) use ($request, $hijo) {
                            $alumno->veces = Rendimiento::where('Alumno', $alumno->Alumno)->where('Escuela', $hijo->hijo->escuela->id)
                                ->where('Curso', $hijo->hijo->codigo)->where('Semestre', '>=', '2015-1')
                                ->where('Semestre', '!=', '2017-0')->where('Semestre', '!=', '2018-0')->where('Semestre', '!=', '2019-0')->where('Promedio', '<', '11')
                                ->where('Semestre', '<', $hijo->curso->semestre)->count();
                            return $alumno;
                        });
                    }
                    return PDF::loadView('app.trabajador.alumnos.print_con_hijos', compact('trabajador', 'alumnos', 'tipo', 'curso_programado', 'escuela', 'hijos'))
                        ->stream($curso_programado->datoscurso->Nombre . ' - ' . $curso_programado->Seccion . ' - ' . $curso_programado->Semestre . ' - con integraciones.pdf');
                }
            }

            return PDF::loadView('app.trabajador.alumnos.print', compact('trabajador', 'alumnos', 'tipo', 'curso_programado', 'escuela'))
                ->stream($curso_programado->datoscurso->Nombre . ' - ' . $curso_programado->Seccion . ' - ' . $curso_programado->Semestre . '.pdf');
        }
        return view('app.trabajador.alumnos.show', compact('trabajador', 'alumnos', 'tipo', 'curso_programado', 'escuela'));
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
