<?php

namespace App\Http\Controllers;

use App\Escuela;
use App\Silabo;
use App\Traits\AsignaVariables;
use DB;
use PDF;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;

class EscuelaController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $escuelas = Escuela::where('activo', '1')->get();
        $semestre = $this->inicializarSemestre(request());

        $escuelas = DB::connection('sqlsrv')->select("SELECT F.Descripcion AS 'facultad', E.Descripcion AS 'escuela', COUNT(DISTINCT R.Alumno) AS 'alumnos'
        FROM Rendimiento R INNER JOIN Escuela E ON E.Escuela = R.Escuela
INNER JOIN Facultad F ON F.Facultad = E.Facultad
WHERE R.Semestre = ? AND R.TipoAprobado = ?
GROUP BY F.Descripcion, E.Descripcion ORDER BY F.Descripcion, E.Descripcion", [$semestre, 'M']);

        $escuelas = $this->convierteConsultaAObjeto($escuelas);
        return PDF::loadView('pages.escuela.index', compact('escuelas', 'semestre', 'egresados'))->stream('Lista de alumnos por escuela.pdf');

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
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Escuela $escuela, Request $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings.semestre');
        $escuela->matriculas_validadas = $escuela->numero_alumnos_validados($semestre);
        $escuela->matriculas_totales = $escuela->numero_alumnos($semestre);
        $escuela->matriculas = $escuela->rendimientos()->where('semestre', $semestre)->count();
        $escuela->encuestas = $escuela->rendimientos()->where('semestre', $semestre)->where('encuesta', true)->count();
        $escuela->pocentaje_encuestas = $escuela->matriculas ? round($escuela->encuestas * 100 / $escuela->matriculas, 2) : 0;
        $cursos = $escuela->cursos()->programados($semestre)->count();
        $escuela->numero_silabos = $escuela->silabos()->where('semestre', $semestre)->count();
        $escuela->cursos = $cursos;
        $escuela->porcentaje_silabos = $cursos ? round($escuela->numero_silabos * 100 / $cursos, 2) : 0;

        return view('app.escuela.show', compact('escuela', 'semestre'));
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
    public function bi()
    {
        return view('app.escuelas.reportesbi');
    }
}
