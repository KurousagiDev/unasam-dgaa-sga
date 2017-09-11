<?php

namespace App\Http\Controllers\Web\Escuela;

use DB;
use App\Escuela;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class PreMatriculaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
    public function show(Escuela $escuela, $semestre)
    {
        $cursos = collect(DB::connection('sqlsrv')->select('SELECT R.Curso AS codigo_curso, R.Curricula AS curricula, C.Nombre AS nombre_curso, C.Ciclo AS ciclo, C.TipoCurso AS tipo_curso,
C.NumeroCreditos AS creditos, C.HorasTeoria AS ht, C.HorasPractica AS hp, D.Descripcion AS departamento, COUNT(DISTINCT R.Alumno) AS alumnos
FROM Curso C INNER JOIN Rendimiento R ON C.Curso = R.Curso AND C.Escuela = R.Escuela AND C.curricula = R.curricula
INNER JOIN DepartamentoAcademico D ON D.DepartamentoAcademico = C.DepartamentoAcademico
WHERE R.Escuela = ? AND R.Semestre = ? AND C.Ciclo NOT IN (\'I\',\'III\')
GROUP BY R.Curso, R.Curricula, C.Nombre, C.Ciclo, C.TipoCurso, C.NumeroCreditos, C.HorasTeoria, C.HorasPractica, D.Descripcion
ORDER BY C.ciclo, C.Nombre', [
            $escuela->escuela_id, $semestre
        ]));

        $cursos->map(function($curso){
            $curso->nombre_curso = utf8_encode($curso->nombre_curso);
            $curso->departamento = utf8_encode($curso->departamento);

            return $curso;
        });

        $escuelas = user()->escuelas;
        return view('app.escuela.requerimiento.show', compact('escuela','semestre','cursos','escuelas'));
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
