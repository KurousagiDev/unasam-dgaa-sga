<?php

namespace App\Http\Controllers\Web\Departamento;


use App\DepartamentoAcademico;
use App\Http\Requests\DepartamentoRequest as Request;
use App\Http\Controllers\Controller;

class ProcesosController extends Controller
{
    public function carga_academica($departamento, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        return view('app.departamento.procesos.carga_academica', compact('departamento'));
    }

    public function cumplimiento($departamento, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        return view('app.departamento.procesos.cumplimiento_recursos', compact('departamento'));
    }
}
