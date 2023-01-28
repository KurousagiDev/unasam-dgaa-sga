<?php

namespace Calidad\Http\Controllers;

use Calidad\Models\Pregunta;
use Calidad\Models\Criterio;
use Illuminate\Http\Request;

class PreguntasController extends Controller
{
    public function index()
    {
        $criterios = $this->convierteModelosAObjeto(Criterio::with('preguntas')->get());
        return compact('criterios');
    }

    public function store(Request $request)
    {

        $data = $request->all();
     //   $data['nombre'] = utf8_decode($data['nombre']);
        //$data['descripcion'] = utf8_decode($data['descripcion']);
        $pregunta = Pregunta::create($data);

        return $pregunta;
    }

    public function show($pregunta)
    {
        $pregunta = Pregunta::findOrFail($pregunta);
        return  $this->convierteModeloAObjeto(collect($pregunta));
    }

    public function update($pregunta, Request $request)
    {
        $pregunta = Pregunta::findOrFail($pregunta);
        $data = $request->all();
        $data['nombre'] = utf8_decode($data['nombre']);
        $data['descripcion'] = utf8_decode($data['descripcion']);
        $pregunta->update($data);

        return $this->convierteModelosAObjeto($pregunta->criterio->preguntas);
    }

    public function destroy($pregunta)
    {
        $pregunta = Pregunta::findOrFail($pregunta);
        $pregunta->delete();
    }
}
