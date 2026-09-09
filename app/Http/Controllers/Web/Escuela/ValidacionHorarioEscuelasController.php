<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Escuela;
use App\Models\Sga\Horario;
use App\Rendimiento;
use App\Semestre;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ValidacionHorarioEscuelasController extends Controller
{
    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();

        $escuelasConRendimiento = Rendimiento::where('Semestre', $semestre)
            ->distinct()
            ->pluck('Escuela');

        $escuelas = Escuela::whereIn('escuela_id', $escuelasConRendimiento)
            ->whereIn('id', user()->escuelas()->pluck('id'))
            ->orderBy('nombre', 'Asc')
            ->get();

        $horarios = Horario::where('semestre', $semestre)
            ->whereIn('escuela_id', $escuelas->pluck('id'))
            ->with('validador')
            ->get()
            ->keyBy('escuela_id');

        return view('pages.escuelas.validacion_horario.index', compact('escuelas', 'semestres', 'semestre', 'horarios'));
    }
}
