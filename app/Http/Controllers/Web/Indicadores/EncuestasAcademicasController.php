<?php

namespace App\Http\Controllers\Web\Indicadores;

use App\ActividadSemestral;
use App\CursoProgramado;
use App\Docente;
use App\Models\Indicadores\EncuestaAcademica;
use App\Models\Sga\Silabo;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class EncuestasAcademicasController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $semestres = $this->listarSemestres('2007-1');
        return view('app.indicadores.encuestas_academicas.index', compact('semestres'));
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($semestre, Request $request)
    {
        $resultados = DB::connection('sqlsrv')->select('EXEC indicadores.kw_encuetas_academicas_resumen ?,?', [$semestre, $request->get('tipo')]);
        $resultados = $this->convierteConsultaAObjeto($resultados);
        $total_items = $resultados->sum('items');
        $actividades = ActividadSemestral::where('semestre', $semestre)->distinct('trabajador_id')->get()->count();
        $legajos = Docente::where('semestre', $semestre)->distinct('trabajador')->get()->count();
        $docentes = CursoProgramado::where('Semestre', $semestre)->select('TrabajadorTeoria')->distinct('TrabajadorTeoria')->get()->count();

        return compact('resultados', 'actividades', 'legajos', 'docentes', 'total_items');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
