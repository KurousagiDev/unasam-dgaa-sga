<?php

namespace App\Http\Controllers\web\Escuela;

use App\Semestre;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class IndicadoresController extends Controller
{
    use AsignaVariables;
    public function show($escuela){
        $semestres=Semestre::all();
        $escuelas = user()->escuelas;
        $escuela = user()->escuelas()->findOrFail($escuela);

        return view('app.escuela.indicadores.gestion_horarios.show', compact('escuelas','semestre','semestres','escuela'));
    }
    public function matriculas($escuela){
        $semestres=Semestre::all();
        $escuelas = user()->escuelas;
        $escuela = user()->escuelas()->findOrFail($escuela);

        return view('app.escuela.indicadores.matriculas.show', compact('escuelas','semestre','semestres','escuela'));
    }

    public function index($escuela,$semestre){
        $semestres=Semestre::all();
        $escuelas = user()->escuelas;
        $escuela = user()->escuelas()->findOrFail($escuela);
        return view('app.escuela.indicadores.gestion_horarios.index', compact('escuelas','semestre','semestres','escuela'));
    }
}
