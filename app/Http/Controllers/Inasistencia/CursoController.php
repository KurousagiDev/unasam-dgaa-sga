<?php

namespace App\Http\Controllers\Asistencia;

use App\Models\Asistencia\Curso;
use App\Http\Requests\TrabajadorRequest as Request;
use App\Trabajador;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CursoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Trabajador $trabajador
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador, Request $request)
    {

        return view('asistencia.docente.curso.index', ['docente' => $trabajador]);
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
    public function show($trabajador, Request $request)
    {
        $cursos = Curso::where('Trabajador', $trabajador)->get();
        $cursos->map(function ($curso) {
            $curso->Escuela = utf8_encode($curso->Escuela);
            $curso->Nombre = utf8_encode($curso->Nombre);

            return $curso;
        });
        return $cursos;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Trabajador $trabajador, Clase $clase, Request $request)
    {
        $tipo_hora = $request->get('tipohora');
        $curso_programado = $request->get('curso_programado');

        DB::connection('sqlsrv')->insert("exec asistencia.registro_asistencia ?,?,?", [$trabajador, $tipo_hora, $curso_programado]);


        if ($tipo_hora === 'P') {
            $a = DB::connection('sqlsrv')->select("select aa.id, aa.Alumno cod, a.NombreCompleto est, aa.estado, cp.Trabajador from CursoProgramadoGrupo cp inner join asistencia.cronogramas c on cp.CursoProgramadoGrupo=c.CursoProgramadoGrupo inner join asistencia.clases cl on c.id=cl.cronograma_id inner join asistencia.asistencias aa on aa.clase_id=cl.id inner join Alumno a on aa.alumno=a.Alumno where cl.id = ? ORDER BY a.NombreCompleto", [$curso_programado]);
        } else {
            $a = DB::connection('sqlsrv')->select("select aa.id, aa.Alumno cod, a.NombreCompleto est, aa.estado, cp.Trabajador from CursoProgramado cp inner join asistencia.cronogramas c on cp.CursoProgramado=c.CursoProgramado inner join asistencia.clases cl on c.id=cl.cronograma_id inner join asistencia.asistencias aa on aa.clase_id=cl.id inner join Alumno a on aa.alumno=a.Alumno where cl.id = ? ORDER BY a.NombreCompleto", [$curso_programado]);
        }

        $a = collect($a);
        $a = $a->sortBy('NombreCompleto');
        $a->map(function ($alumno) {
            $alumno->est = utf8_encode($alumno->est);
            $alumno->estado = $alumno->estado == 1 ? true : false;
            return $alumno;
        });
        return ['alumnos' => $a];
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
