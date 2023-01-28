<?php

namespace Evaluacion\Http\Controllers;

use Evaluacion\Models\NecesidadCapacitacion;
use Illuminate\Http\Request;
use PDF;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class NecesidadesCapacitacionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        return view('addons.evaluaciones.necesidades_capacitacion.create');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $formatos = NecesidadCapacitacion::with('funciones','cursos')->get();
        return PDF::loadview('addons.evaluaciones.necesidades_capacitacion.show', compact('formatos'))->stream('FORMATOS DE DETECCIÓN DE NECESIDADES DE CAPACITACIÓN');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        abort(403);
        $data = $request->all();
        $data['usuario_id'] = user()->getId();
        $data['usuario_type'] = get_class(user());
        $data['comentarios'] = utf8_decode($data['comentarios']);
        $necesidades = NecesidadCapacitacion::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->get();
        foreach ($necesidades as $n) {
            $n->cursos()->delete();
            $n->funciones()->delete();
        }
        NecesidadCapacitacion::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->delete();


        $necesidad = NecesidadCapacitacion::create($data);

        foreach ($request->get('cursos') as $curso) {
            $curso['nombre'] = utf8_decode($curso['nombre']);
            $curso['justificacion'] = utf8_decode($curso['justificacion']);
            $necesidad->cursos()->create($curso);
        }
        foreach ($request->get('funciones') as $funcion) {

            $funcion['nombre'] = utf8_decode($funcion['nombre']);
            $necesidad->funciones()->create($funcion);
        }

        return 'Correcto';
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($necesidad)
    {
        $necesidad = NecesidadCapacitacion::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->first();
        if (!$necesidad) {
            $necesidad = new NecesidadCapacitacion();
            return response([
                'flag' => false,
                'necesidad' => $necesidad
            ]);
        }

        //$necesidad->load('cursos', 'funciones');
        $necesidad->comentarios = utf8_encode($necesidad->comentarios);
        $necesidad->cursos = $this->convierteModelosAObjeto($necesidad->cursos()->get());
        $necesidad->funciones = $this->convierteModelosAObjeto($necesidad->funciones()->get());
        return response([
            'flag' => true,
            'necesidad' => $necesidad
        ]);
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
