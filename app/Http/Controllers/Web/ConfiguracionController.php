<?php

namespace App\Http\Controllers\Web;

use App\Configuracion;
use App\Semestre;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ConfiguracionController extends Controller
{
    public function index()
    {
        $configuraciones = Configuracion::orderBy('semestre', 'Desc')->get();
        return view('app.configuraciones.index', compact('configuraciones'));
    }

    public function create()
    {
        $configuraciones = Configuracion::orderBy('semestre', 'Desc')->get();

        $semestres = Semestre::whereNotIn('Semestre', $configuraciones->pluck('semestre'))->orderBy('Semestre', 'Desc')->get();
        return view('app.configuraciones.create', compact('semestres'));
    }

    public function store(Request $request)
    {
        Configuracion::create($request->all());

        return redirect(route('configuraciones.index'));
    }
}
