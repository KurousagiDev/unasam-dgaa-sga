<?php

namespace Calidad\Http\Controllers;

use Calidad\Models\Escala;
use Illuminate\Http\Request;

class EscalasController extends Controller
{
    public function index()
    {
        return $this->convierteModelosAObjeto(Escala::get());
    }

    public function store(Request $request)
    {

        $data = $request->all();
        $data['nombre'] = utf8_decode($data['nombre']);
        Escala::create($data);
    }

    public function show($escala)
    {
        $escala = Escala::findOrFail($escala);
        return  $this->convierteModeloAObjeto(collect($escala));
    }

    public function update($escala, Request $request)
    {
        $escala = Escala::findOrFail($escala);
        $data = $request->all();
        $data['nombre'] = utf8_decode($data['nombre']);
        $escala->update($data);
    }

    public function destroy($escala)
    {
        $escala = Escala::findOrFail($escala);
        $escala->delete();
    }
}
