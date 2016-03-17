<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\DatosSocioeconomicos;
use App\Ficha;
use App\Modalidad;
use App\SituacionEconomica;
use App\SituacionVivienda;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;

class FichaAlumnoController extends Controller
{
    /**
     * Retorna la página de creación de una nueva ficha
     *
     * @param Alumno $alumno
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create(Alumno $alumno)
    {

        $modalidades = Modalidad::all();
        return view('pages.ficha.create', compact('modalidades', 'alumno'));
    }

    public function store(Alumno $alumno, Request $request)
    {
        $datos_socioeconomicos = DatosSocioeconomicos::create($request->get('datos_socioeconomicos'));
        $situacion_economica = SituacionEconomica::create($request->get('situacion_economica'));
        $situacion_vivienda = SituacionVivienda::create($request->get('situacion_vivienda'));

    }

    public function show(Alumno $alumno, Ficha $ficha)
    {
        return view('pages.ficha.show', compact('ficha', 'alumno'));
    }
}
