<?php

namespace App\Http\Controllers\Web\Supervision;

use App\CargaLectiva;
use App\Models\Supervision\Asistencia;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AsistenciaController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $clases = DB::connection('sqlsrv')->select('EXEC supervisiones.kw_asistencia_index ?', [$semestre]);
        $clases = $this->convierteConsultaAObjeto($clases);
        $clases = $clases->sortBy('supervisado');

        return view('supervisiones.asistencia.index', compact('clases', 'semestre'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $clase = DB::connection('sqlsrv')->select('EXEC supervisiones.kw_asistencia_create_obtener_carga_lectiva ?', [$request->get('clase')]);
        $clase = $this->convierteConsultaAObjeto($clase)[0];

        $alumnos = DB::connection('sqlsrv')->select('EXEC supervisiones.kw_asistencia_create_obtener_alumnos ?', [$request->get('clase')]);

        return view('supervisiones.asistencia.create', compact('clase', 'alumnos'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $datos = $request->all();

        $datos['supervisor_id'] = user()->id;

        Asistencia::create($datos);

        return redirect(route('supervision.asistencia.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
