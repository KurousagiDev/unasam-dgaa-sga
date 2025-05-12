<?php

namespace App\Http\Controllers;

use App\Semestre;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;

class ProrateoController extends Controller
{
    use AsignaVariables;

    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        // $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = Semestre::findOrFail($semestre);

        $cursos_integrados = DB::connection('sqlsrv')->select('EXEC sga.kw_prorateo_pagos_nivelacion ?', [$semestre->Semestre]);
        $cursos_integrados = $this->convierteConsultaAObjeto($cursos_integrados);
        $cursos_integrados = $cursos_integrados->whereInLoose('padre.escuela.id', user()->escuelas()->pluck('escuelas.escuela_id')->toArray());
        $cursos_integrados = $cursos_integrados->groupBy('padre.curso_programado_group');

        $cursos_final = collect([]);
        foreach ($cursos_integrados as $hijos) {
            $hijos_final = collect([]);
            foreach ($hijos as $hijo) {
                $hijos_final->push($hijo->hijo);
            }
            $hijo->hijos = $hijos_final;
            $cursos_final->push($hijo);
        }
        $cursos_integrados = $cursos_final;

        $cursos_no_integrados = DB::connection('sqlsrv')->select('EXEC sga.kw_prorateo_pagos_nivelacion_no_integrados ?', [$semestre->Semestre]);
        $cursos_no_integrados = $this->convierteConsultaAObjeto($cursos_no_integrados);
        $cursos_no_integrados = $cursos_no_integrados->whereInLoose('escuela.id', user()->escuelas()->pluck('escuelas.escuela_id')->toArray());

        return view('app.prorateo.index', compact('semestre', 'cursos_integrados', 'cursos_no_integrados'));
    }
}
