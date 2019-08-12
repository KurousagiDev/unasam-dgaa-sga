<?php

namespace App\Http\Controllers\Web\Facultad;

use App\CursoProgramado;
use App\Escuela;
use App\Semestre;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class RecursosController extends Controller
{
    public function formulas($facultad, $semestre)
    {
        $facultades = user()->facultades;
        $semestres =Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
        $cargas = array();

        $escuelas = Escuela::where('facultad_id', $facultad)->get();
        foreach ($escuelas as $esc) {
            array_push($cargas, ['escuela_id' => $esc->escuela_id, 'escuela' => $esc->nombre,
                'num_fr' => CursoProgramado::where('semestre', $semestre)
                    ->where('Escuela', $esc->escuela_id)
                    ->with('formulas')
                    ->distinct()
                    ->count(),
                'num_secciones' => CursoProgramado::select('Escuela', 'Curso', 'Seccion')
                    ->where('Semestre', $semestre)
                    ->where('Escuela', $esc->escuela_id)
                    ->count('Seccion'),
                'num_cursos' => CursoProgramado::select('Escuela', 'Curso', 'Seccion')
                    ->where('Semestre', $semestre)
                    ->where('Escuela', $esc->escuela_id)
                    ->distinct()
                    ->count('Curso')]);
        }
        dd($cargas);
        dd(CursoProgramado::withCount(['formulas'])
            ->where('Semestre', $semestre)
            ->where('escuela', '25')
            ->count());

        return view('app.facultad.recursos.formulas', compact('facultad', 'facultades', 'semestres'));
    }

    public function notas()
    {
        $facultades = user()->facultades;
        $semestres = Semestre::all();
        return view('app.facultad.recursos.notas', compact('facultad', 'facultades', 'semestres'));
    }

    public function plan_semanal()
    {
        $facultades = user()->facultades;
        $semestres = Semestre::all();
        return view('app.facultad.recursos.plan_accion', compact('facultad', 'facultades', 'semestres'));
    }
}
