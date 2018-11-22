<?php

namespace App\Http\Controllers\Web\Departamento;

use App\DepartamentoAcademico;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use PDF;
class SvaController extends Controller
{
    use AsignaVariables;
    public function show($departamento,Request $request){

        $sva=DB::connection('pgsql')->table('sga.kv_view_uso_sva')->where('DepartamentoAcademico',$departamento)->get();
        $sva=$this->convierteConsultaAObjeto($sva);
        $departamentos=user()->departamentos;
        $departamento=user()->departamentos()->findOrFail($departamento);
        if ($request->has('pdf')) {
            return PDF::loadView('app.departamento.sva.print', compact('sva', 'semestres', 'departamentos','departamento'))->stream();
        }
        return view('app.departamento.sva.show', compact('sva','semestres','departamentos'));
    }



}
