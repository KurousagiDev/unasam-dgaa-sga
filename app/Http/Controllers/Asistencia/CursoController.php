<?php

namespace App\Http\Controllers\Asistencia;

use App\Models\Asistencia\Curso;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CursoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador)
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
    public function show($trabajador)
    {
        return Curso::where('Trabajador', $trabajador)->get();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($trabajador, Request $request)
    {
        $tipo_hora = $request->get('tipohora');
        DB::connection('sqlsrv')->insert("exec asistencia.registro_asistencia ?,?", [$trabajador, $tipo_hora]);
        $a = DB::connection('sqlsrv')->select("SELECT aa.id, aa.Alumno cod, a.NombreCompleto est, aa.estado status, cp.Trabajador
FROM CursoProgramadoGrupo cp
INNER JOIN asistencia.cronogramas c ON cp.CursoProgramadoGrupo=c.CursoProgramadoGrupo
INNER JOIN asistencia.clases cl ON c.id=cl.cronograma_id
INNER JOIN asistencia.asistencias aa ON aa.clase_id=cl.id
INNER JOIN Alumno a ON aa.alumno=a.Alumno
WHERE (GETDATE() BETWEEN cl.fechaini AND cl.fechafin) and cp.Trabajador='$trabajador'");

        return $a;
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
