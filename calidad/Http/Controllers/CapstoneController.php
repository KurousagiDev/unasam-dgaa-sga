<?php

namespace Calidad\Http\Controllers;

use Calidad\Models\Curso;
use Calidad\Models\Escuela;
use Illuminate\Http\Request;

class CapstoneController extends Controller
{
    public function index()
    {
        return $this->convierteModelosAObjeto(Escuela::withCount('resultados')->get());
    }

    public function show(Escuela $escuela)
    {
        //$cursos = $escuela->cursos()->orderBy('id', 'desc')->take(3)->get();
        $cursos = $escuela->cursos()->get();
        $cursos->map(function ($curso){
            $seleccionados = $curso->resultados()->get()->pluck('id')->toArray();
            return $curso->resultados_seleccionados = $seleccionados;
        });
        $escuela->load('resultados');
        $escuela = $this->convierteModeloAObjeto(collect($escuela));
        $escuela['cursos'] = $this->convierteModelosAObjeto($cursos);
        return [
            'escuela' => $escuela,

        ];

    }

    public function update (Curso $curso, Request $request)
    {
        $curso->resultados()->sync($request->get('resultados_seleccionados'));
        $curso->resultados_seleccionados = $curso->resultados->pluck('id');
        $curso->nombre = utf8_encode($curso->nombre);
        $curso->sumilla = utf8_encode($curso->sumilla);
        $curso->resultados = $this->convierteModelosAObjeto($curso->resultados);
        return $curso;
    }
}
