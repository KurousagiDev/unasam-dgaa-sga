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

class CambioGruposController extends Controller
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
                ->take(2)->get();
        }

        if(user()->administrador()){
            return json_encode($alumnos);
        }
        $trabajadores = Trabajador::select('Trabajador', 'NombreCompleto')->whereIn('Trabajador', $alumnos->unique('TrabajadorTeoria')->pluck('TrabajadorTeoria'))->get();
        $alumnos->map(function ($curso) use ($trabajadores) {
            $curso->nombre = utf8_encode($curso->nombre);
            $trabajador = $trabajadores->where('Trabajador', $curso->TrabajadorTeoria)->first() ? $trabajadores->where('Trabajador', $curso->TrabajadorTeoria)->first()->NombreCompleto : '--';
            $curso->docente = utf8_encode($trabajador);
            return $curso;

        });


        return response([
            'alumnos' => $alumnos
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
            ->select('Rendimiento.Alumno as codigo', 'Alumno.NombreCompleto as nombre', 'Rendimiento.Seccion as seccion', 'Rendimiento.Grupo as grupo', 'Rendimiento.Rendimiento as rendimiento')
            ->orderBy('Alumno.NombreCompleto', 'Asc')->get();

        $alumnos->map(function ($alumno) use ($request, $escuela, $semestre) {
            $alumno->nombre = utf8_encode($alumno->nombre);
            $alumno->veces = Rendimiento::where('Alumno', $alumno->codigo)->where('Escuela', $escuela->escuela_id)
                    ->where('Curso', $request->get('curso'))->conAmnistia()->where('Promedio', '<', '11')
                    ->where('Semestre', '<', $semestre)->count() + 1;
            $alumno->seccion_seleccionada = $alumno->seccion . '-' . $alumno->grupo;
            $alumno->cargando = false;
            return $alumno;
        });
        $secciones = collect(DB::connection('sqlsrv')->select('EXEC kw_secciones_programadas ?,?,?,?,?,?',
            ['01', $escuela->escuela_id, $request->get('curricula'), $request->get('curso'), $semestre, 'B']));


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
    public function edit(Escuela $escuela, $id)
    {


    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Escuela $escuela, $id)
    {
        $rendimiento = Rendimiento::findOrFail($id);
        $seccion = explode('-', $request->get('seccion'))[0] ?: '1';
        $grupo = explode('-', $request->get('seccion'))[1] ?: '1';

        if (!in_array($rendimiento->Escuela, user()->escuelas()->pluck('escuelas.escuela_id')->toArray())) {
            return response([
                'message' => 'No puede modificar esta matricula',
                'seccion_seleccionada' => $rendimiento->Seccion . '-' . $rendimiento->Grupo
            ], 403);
        }

        /**
         * Revisa si el alumno tiene cruces de horario
         */
        $cruces = $this->revisaCruces($rendimiento, $seccion, $grupo);
        if ($cruces) {
            return response([
                'message' => 'Tiene un cruce de horarios con: ' . implode(', ', array_column($cruces, 'Nombre')),
                'seccion_seleccionada' => $rendimiento->Seccion . '-' . $rendimiento->Grupo

            ], 403);
        }

        /**
         * Actualiza el rendimiento
         */

        $rendimiento->update([
            'Seccion' => $seccion,
            'Grupo' => $grupo
        ]);

        return [
            'seccion_seleccionada' => $rendimiento->Seccion . '-' . $rendimiento->Grupo
        ];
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

    /**
     * @param $rendimiento
     * @return mixed
     */
    private function revisaCruces($rendimiento, $seccion, $grupo)
    {
        $cruces = DB::connection('sqlsrv')->select("exec kw_cruce_horario_cambio_grupo ?,?,?,?,?,?,?", [
            $rendimiento->Alumno, $rendimiento->Escuela, $rendimiento->Curricula, $rendimiento->Curso,
            $seccion, $grupo, $rendimiento->Semestre
        ]);
        array_map(function ($cruce) {
            return $cruce->Nombre = utf8_encode($cruce->Nombre);
        }, $cruces);
        $cruces = json_decode(json_encode($cruces), true);
        return $cruces;
    }
}
