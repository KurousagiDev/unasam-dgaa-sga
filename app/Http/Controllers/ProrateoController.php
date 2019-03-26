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

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_prorateo_pagos_nivelacion ?', [$semestre->Semestre]);

        $cursos = $this->convierteConsultaAObjeto($cursos);
        $cursos = $cursos->groupBy('padre.curso_programado_id');

        $cursos_final = collect([]);
        foreach ($cursos as $hijos) {
            $hijos_final = collect([]);
            foreach ($hijos as $hijo) {
                $hijos_final->push($hijo->hijo);
            }
            $hijo->hijos = $hijos_final;
            $cursos_final->push($hijo);
        }
        $cursos = $cursos_final;
        return view('app.prorateo.index', compact('semestre', 'cursos'));
    }
}
