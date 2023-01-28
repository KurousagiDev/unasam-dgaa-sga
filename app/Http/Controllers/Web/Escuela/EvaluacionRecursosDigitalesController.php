<?php

namespace App\Http\Controllers\Web\Escuela;

use App\CursoProgramado;
use App\Escuela;
use App\Models\Sga\EvaluacionRecursosDigitales;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class EvaluacionRecursosDigitalesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function index(Escuela $escuela, Request $request)
    {
        $this->authorizeForUser(user(), 'manage', $escuela);

        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();
        $semestre = $this->inicializarSemestre($request);
        $cargas = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_evaluacion_recursos_digitales_index ?,?', [$semestre, $escuela->id]);
        $cargas = $this->convierteConsultaAObjeto($cargas);

        return view('app.escuela.evaluacion_recursos_digitales.index', compact('escuela', 'escuelas', 'semestre', 'semestres', 'cargas'));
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
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Escuela $escuela, $curso_programado)
    {
        $this->authorizeForUser(user(), 'manage', $escuela);

        $curso_programado = CursoProgramado::findOrFail($curso_programado);
        $evaluacion = $curso_programado->evaluaciones_recursos_digitales()->first();
        if(!$evaluacion){
            $evaluacion = new EvaluacionRecursosDigitales();
            $evaluacion->descripcion_didactica = 0;
            $evaluacion->calidad_contenidos = 0;
            $evaluacion->interactividad = 0;
            $evaluacion->motivacion = 0;
            $evaluacion->capacidad_aprendizaje = 0;
            $evaluacion->formato = 0;
        }
        return view('app.escuela.evaluacion_recursos_digitales.edit',
            compact('escuela', 'curso_programado', 'evaluacion'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Escuela $escuela, $curso_programado, Request $request)
    {
        $this->authorizeForUser(user(), 'manage', $escuela);
        $curso_programado = CursoProgramado::findOrFail($curso_programado);

        $data = $request->all();
        $data['usuario_id'] = user()->getId();
        $data['usuario_type'] = get_class(user());
        $data['curso_programado_id'] = $curso_programado;

        $curso_programado->evaluaciones_recursos_digitales()->delete();
        $curso_programado->evaluaciones_recursos_digitales()->create($data);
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
