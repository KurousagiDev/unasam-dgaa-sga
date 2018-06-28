<?php

namespace App\Http\Controllers\Api\Escuela;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Escuela;
use App\Rendimiento;
use App\Trabajador;
use DB;

use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AlumnosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $tipo = $request->has('tipo') ? $request->get('tipo') : 0;
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings.semestre');

        if ($tipo == 0) {
            $alumnos = CursoProgramado::where('CursoProgramado.Escuela', $escuela->escuela_id)->where('CursoProgramado.Semestre', $semestre)->joinRendimientos()->joinCursos()
                ->select('CursoProgramado.TrabajadorTeoria', 'Cursoprogramado.Curso as curso', 'Cursoprogramado.Curricula as curricula', 'Curso.Nombre as nombre', 'Curso.Ciclo as ciclo',
                    'CursoProgramado.Seccion AS seccion', 'CursoProgramado.CursoProgramado', 'CursoProgramado.Escuela as escuela', DB::raw("COUNT(DISTINCT Rendimiento.Alumno) AS 'matriculados', '--' AS 'grupo', '0' AS 'tipo'"))
                ->groupBy('CursoProgramado.TrabajadorTeoria', 'CursoProgramado.CursoProgramado', 'Cursoprogramado.Curricula', 'CursoProgramado.Escuela', 'Cursoprogramado.Curso', 'Curso.Nombre', 'CursoProgramado.Seccion', 'Curso.Ciclo')
                ->get();
        }
        if ($tipo == 1) {
            $alumnos = CursoProgramadoGrupo::where('CursoProgramadoGrupo.Escuela', $escuela->escuela_id)->where('CursoProgramadoGrupo.Semestre', $semestre)->joinRendimientos()->joinCursos()
                ->select('CursoProgramadoGrupo.Trabajador as TrabajadorTeoria', 'CursoProgramadoGrupo.CursoProgramadoGrupo as CursoProgramado', 'CursoProgramadoGrupo.Curso as curso', 'CursoProgramadoGrupo.Curricula as curricula', 'Curso.Nombre as nombre', 'Curso.Ciclo as ciclo',
                    'CursoProgramadoGrupo.Seccion as seccion', 'CursoProgramadoGrupo.Escuela as escuela', 'CursoProgramadoGrupo.Grupo as grupo', DB::raw("COUNT(DISTINCT Rendimiento.Alumno) AS 'matriculados', '1' AS 'tipo'"))
                ->groupBy('CursoProgramadoGrupo.Trabajador', 'CursoProgramadoGrupo.CursoProgramadoGrupo', 'CursoProgramadoGrupo.Escuela', 'CursoProgramadoGrupo.Curricula', 'CursoProgramadoGrupo.Curso', 'Curso.Ciclo', 'Curso.Nombre', 'CursoProgramadoGrupo.Seccion', 'CursoProgramadoGrupo.Grupo')
                ->get();
        }
        if ($tipo == 2) {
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

        return response([
            'alumnos' => $alumnos,
            'tipo' => $tipo
        ], 200);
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
    public function show(Escuela $escuela, $semestre, Request $request)
    {
        $alumnos = Rendimiento::where('Semestre', $semestre)->where('Rendimiento.Escuela', $escuela->escuela_id)->where('Curso', $request->get('curso'))
            ->where('Rendimiento.Curricula', $request->get('curricula'))->where('Seccion', $request->get('seccion'))->where('TipoAprobado', 'M')
            ->joinAlumno()
            ->select('Rendimiento.Alumno as codigo', 'Alumno.NombreCompleto as nombre', 'Rendimiento.Seccion as seccion', 'Rendimiento.Grupo as grupo')
            ->orderBy('Alumno.NombreCompleto', 'Asc')->get();

        $alumnos->map(function ($alumno) use ($request, $escuela, $semestre) {
            $alumno->nombre = utf8_encode($alumno->nombre);
            $alumno->veces = Rendimiento::where('Alumno', $alumno->codigo)->where('Escuela', $escuela->escuela_id)
                    ->where('Curso', $request->get('curso'))
                    ->conAmnistia()->where('Promedio', '<', '11')
                    ->where('Semestre', '<', $semestre)->count() + 1;

            return $alumno;
        });
        $secciones = $alumnos->unique('grupo')->pluck('grupo');
        $secciones->push(0);


        return response([
            'alumnos' => $alumnos,
            'secciones' => $secciones
        ], 200);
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
