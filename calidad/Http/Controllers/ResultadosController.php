<?php

namespace Calidad\Http\Controllers;

use Calidad\Models\Resultado;
use Illuminate\Http\Request;

class ResultadosController extends Controller
{
    public function index()
    {
        return $this->convierteModelosAObjeto(Resultado::get());
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['nombre'] = decode($data['nombre']);
        $data['descripcion'] = decode($data['descripcion']);
        Resultado::create($data);
    }

    public function show($resultado)
    {
        $resultado = Resultado::findOrFail($resultado);
        return $this->convierteModeloAObjeto(collect($resultado));
    }

    public function update($resultado, Request $request)
    {
        $resultado = Resultado::findOrFail($resultado);

        $data = $request->all();
        $data['nombre'] = decode($data['nombre']);
        $data['descripcion'] = decode($data['descripcion']);

        $resultado->update($data);
    }

    public function destroy($resultado)
    {
        $resultado = Resultado::findOrFail($resultado);
        $resultado->delete();
    }
}
