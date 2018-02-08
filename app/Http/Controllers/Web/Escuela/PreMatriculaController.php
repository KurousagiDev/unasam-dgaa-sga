<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Curso;
use App\Rendimiento;
use App\Traits\AsignaVariables;
use DB;
use App\Escuela;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class PreMatriculaController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $cursos = collect(DB::connection('sqlsrv')->select('SELECT R.Curso AS codigo_curso, R.Curricula AS curricula, C.Nombre AS nombre_curso, C.Ciclo AS ciclo, C.TipoCurso AS tipo_curso,
C.NumeroCreditos AS creditos, C.HorasTeoria AS ht, C.HorasPractica AS hp, D.Descripcion AS departamento, COUNT(DISTINCT R.Alumno) AS alumnos,
COUNT(DISTINCT CASE WHEN A.pago = 1 THEN R.Alumno END) AS alumnos_con_pago
FROM Curso C INNER JOIN Rendimiento R ON C.Curso = R.Curso AND C.Escuela = R.Escuela AND C.curricula = R.curricula
INNER JOIN DepartamentoAcademico D ON D.DepartamentoAcademico = C.DepartamentoAcademico
INNER JOIN Alumno A ON A.Alumno = R.Alumno

WHERE R.Escuela = ? AND R.Semestre = ?
GROUP BY R.Curso, R.Curricula, C.Nombre, C.Ciclo, C.TipoCurso, C.NumeroCreditos, C.HorasTeoria, C.HorasPractica, D.Descripcion
ORDER BY C.ciclo, C.Nombre', [
            $escuela->escuela_id, $semestre
        ]));

        $cursos->map(function ($curso) {
            $curso->nombre_curso = utf8_encode($curso->nombre_curso);
            $curso->departamento = utf8_encode($curso->departamento);
            return $curso;
        });

        $escuelas = user()->escuelas;
        return view('app.escuela.requerimiento.index', compact('escuela', 'semestre', 'cursos', 'escuelas'));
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
        $query = Rendimiento::select('Rendimiento.Alumno', 'Alumno.NombreCompleto', 'Rendimiento.Vez')
            ->join('Alumno', 'Rendimiento.Alumno', ' = ', 'Alumno.Alumno')
            ->where('Rendimiento.Curso', $request->get('curso'))
            ->where('Rendimiento.Curricula', $request->get('curricula'))
            ->where('Rendimiento.Semestre', $semestre)
            ->where('Rendimiento.Sede', '01')
            ->where('Rendimiento.Escuela', $escuela->escuela_id)
            ->orderBy('Alumno.NombreCompleto');


        $alumnos = $query->get();

        $alumnos->map(function ($alumno) use ($request, $escuela, $semestre) {
            $alumno->veces = Rendimiento::where('Alumno', $alumno->Alumno)->where('Escuela', $escuela->escuela_id)
                    ->where('Curso', $request->get('curso'))->where('Semestre', '>=', '2015-1')
                    ->where('Semestre', '!=', '2017-0')->where('Promedio', '<', '11')
                    ->where('Semestre', '<', $semestre)->count() + 1;
            return $alumno;
        });
        $curso = Curso::where('Escuela', $escuela->escuela_id)->where('Curricula', $request->get('curricula'))
            ->where('Curso', $request->get('curso'))->first();
        return view('app.escuela.requerimiento.show', compact('alumnos', 'escuela', 'semestre', 'cursos', 'escuelas', 'curso', 'semestre'));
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
