<?php

namespace App\Http\Controllers\Web\Departamento;

use App\DepartamentoAcademico;
use App\Semestre;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use PDF;

class AsistenciaController extends Controller
{
    use AsignaVariables;
    public function show($departamento,$semestre,Request $request) {
        $asistencias=DB::connection('sqlsrv')->select('asistencia.kv_departamento_uso_asistencia ? ,?',[$departamento,$semestre]);
        $asistencias=$this->convierteConsultaAObjeto($asistencias);
        $semestres=Semestre::all();
        $departamentos=user()->departamentos;
        $departamento=user()->departamentos()->findOrFail($departamento);
        if ($request->has('pdf')) {
            return PDF::loadView('app.departamento.asistencia.print', compact('asistencias', 'semestres', 'departamentos','departamento'))->stream();
        }
        return view('app.departamento.asistencia.show', compact('asistencias','semestres','departamentos'));
        }

}
