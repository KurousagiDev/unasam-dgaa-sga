<?php

namespace Calidad\Http\Controllers;

use Calidad\Models\Criterio;
use Calidad\Models\Resultado;
use Illuminate\Http\Request;

class CriteriosController extends Controller
{
    public function index()
    {
        $resultados = $this->convierteModelosAObjeto(Resultado::with('criterios')->get());
        return compact('resultados');
    }

    public function store(Request $request)
    {

        $data = $request->all();
     //   $data['nombre'] = utf8_decode($data['nombre']);
        //$data['descripcion'] = utf8_decode($data['descripcion']);
        $criterio = Criterio::create($data);

        return $criterio;
    }

    public function show($criterio)
    {
        $criterio = Criterio::findOrFail($criterio);
        return  $this->convierteModeloAObjeto(collect($criterio));
    }

    public function update($criterio, Request $request)
    {
        $criterio = Criterio::findOrFail($criterio);
        $data = $request->all();
        $data['nombre'] = utf8_decode($data['nombre']);
        $data['descripcion'] = utf8_decode($data['descripcion']);
        $criterio->update($data);

        return $this->convierteModelosAObjeto($criterio->resultado->criterios);
    }

    public function destroy($criterio)
    {
        $criterio = Criterio::findOrFail($criterio);
        $criterio->delete();
    }
}
