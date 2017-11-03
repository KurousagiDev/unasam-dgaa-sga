<?php

namespace App\Http\Controllers\Web\Escuela;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Escuela;
use PDF;
use DB;
use App\Trabajador;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AlumnosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela)
    {
        return view('app.escuela.alumnos.index', compact('escuela'));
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
    public function show(Escuela $escuela, $id, Request $request)
    {
        $tipo = $request->has('tipo') ? $request->get('tipo') : 0;

        if ($tipo == 0) {
            $curso = CursoProgramado::where('CursoProgramado', $id)->select('Escuela', 'Curso', 'Semestre', 'Curricula', 'Seccion','TrabajadorTeoria as Trabajador','CursoProgramado')->first();
        }
        if ($tipo == 1) {
            $curso = CursoProgramadoGrupo::where('CursoProgramadoGrupo', $id)->select('Escuela', 'Curso', 'Semestre', 'Curricula', 'Seccion','Trabajador','CursoProgramadoGrupo as CursoProgramado')->first();
        }
        $curso_json = json_encode($curso);


        return view('app.escuela.alumnos.show', compact('curso', 'escuela', 'tipo', 'curso_json'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Escuela $escuela, $semestre, Request $request)
    {
        $tipo = $request->has('tipo') ? $request->get('tipo') : 0;

        if ($tipo == 0) {
            $alumnos = CursoProgramado::where('CursoProgramado.Escuela', $escuela->escuela_id)->where('CursoProgramado.Semestre', $semestre)->joinRendimientos()->joinCursos()
                ->select('CursoProgramado.TrabajadorTeoria', 'Cursoprogramado.Curso as curso', 'Cursoprogramado.Curricula as curricula', 'Curso.Nombre as nombre', 'Curso.Ciclo as ciclo',
                    'CursoProgramado.Seccion AS seccion', 'CursoProgramado.CursoProgramado', 'CursoProgramado.Escuela as escuela', DB::raw("COUNT(DISTINCT Rendimiento.Alumno) AS 'matriculados', '--' AS 'grupo', '0' AS 'tipo'"))
                ->groupBy('CursoProgramado.TrabajadorTeoria', 'CursoProgramado.CursoProgramado', 'Cursoprogramado.Curricula', 'CursoProgramado.Escuela', 'Cursoprogramado.Curso', 'Curso.Nombre', 'CursoProgramado.Seccion', 'Curso.Ciclo')
                ->orderBy('Cursoprogramado.Curso')
                ->get();
            $tipo_texto = 'Listado maestro - Matriculados por curso';
        }
        if ($tipo == 1) {
            $alumnos = CursoProgramadoGrupo::where('CursoProgramadoGrupo.Escuela', $escuela->escuela_id)->where('CursoProgramadoGrupo.Semestre', $semestre)->joinRendimientos()->joinCursos()
                ->select('CursoProgramadoGrupo.Trabajador as TrabajadorTeoria', 'CursoProgramadoGrupo.CursoProgramadoGrupo as CursoProgramado', 'CursoProgramadoGrupo.Curso as curso', 'CursoProgramadoGrupo.Curricula as curricula', 'Curso.Nombre as nombre', 'Curso.Ciclo as ciclo',
                    'CursoProgramadoGrupo.Seccion as seccion', 'CursoProgramadoGrupo.Escuela as escuela', 'CursoProgramadoGrupo.Grupo as grupo', DB::raw("COUNT(DISTINCT Rendimiento.Alumno) AS 'matriculados', '1' AS 'tipo'"))
                ->groupBy('CursoProgramadoGrupo.Trabajador', 'CursoProgramadoGrupo.CursoProgramadoGrupo', 'CursoProgramadoGrupo.Escuela', 'CursoProgramadoGrupo.Curricula', 'CursoProgramadoGrupo.Curso', 'Curso.Ciclo', 'Curso.Nombre', 'CursoProgramadoGrupo.Seccion', 'CursoProgramadoGrupo.Grupo')
                ->orderBy('Cursoprogramado.Curso')
                ->get();
            $tipo_texto = 'Matriculados por grupo';
        }
        if ($tipo == 2) {
            $tipo_texto = 'Consolidado de alumnos matriculados';
            $alumnos = collect(DB::connection('sqlsrv')->select('spIT_CAReporteMatriculados ?,?,?', array('01', $escuela->escuela_id, $semestre)));
        }

        if ($tipo != 2) {
            $trabajadores = Trabajador::select('Trabajador', 'NombreCompleto')->whereIn('Trabajador', $alumnos->unique('TrabajadorTeoria')->pluck('TrabajadorTeoria'))->get();
            $alumnos->map(function ($curso) use ($trabajadores) {
                $curso->nombre = utf8_encode($curso->nombre);
                $trabajador = $trabajadores->where('Trabajador', $curso->TrabajadorTeoria)->first() ? $trabajadores->where('Trabajador', $curso->TrabajadorTeoria)->first()->NombreCompleto : '--';
                $curso->docente = utf8_encode($trabajador);
                return $curso;
            });
        } else {
            $alumnos->map(function ($curso) {
                $curso->nombrecompleto = utf8_encode($curso->nombrecompleto);
                $curso->escuelita = utf8_encode($curso->escuelita);
                return $curso;
            });
        }

        return PDF::loadView('app.escuela.alumnos.print', compact('alumnos', 'tipo', 'tipo_texto', 'semestre', 'escuela'))
            ->stream($tipo_texto . ' - ' . $escuela->nombre . '.pdf');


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
