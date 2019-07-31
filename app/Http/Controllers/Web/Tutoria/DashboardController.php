<?php

namespace App\Http\Controllers\Web\Tutoria;

use App\Models\Tutoria\Tutor;
use App\Trabajador;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function administrador(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $tutores = Tutor::where('semestre', $semestre)->count();

        return view('tutoria.dashboard.administrador', compact('semestre', 'tutores'));
    }

    public function docente(Trabajador $trabajador, Requests\TrabajadorRequest $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $designaciones = $trabajador->designaciones_tutor()->where('semestre', $semestre)->with('tutorados')->get();

        $tutorados = $designaciones->pluck('tutorados')->flatten()->count();
        return view('tutoria.dashboard.docente', compact('semestre', 'trabajador', 'tutorados'));

    }
}
