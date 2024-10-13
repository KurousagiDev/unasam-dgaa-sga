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

class SvaController extends Controller
{
    use AsignaVariables;

    public function show($departamento,$semestre, Request $request)
    {
        abort(403);
        $sva = DB::connection('sqlsrv')->select("EXEC sva.kv_obtener_uso_cda ?,?",[$departamento,$semestre]);
        $sva = $this->convierteConsultaAObjeto($sva);
        $departamentos = user()->departamentos;
        $departamento = user()->departamentos()->findOrFail($departamento);
        $tdocentes = $sva->count();
        $semestres = Semestre::all();
        if($tdocentes==0){
        $tdocentes=1;
        }
        $tdocentesusan = $sva->filter(function ($a) {
            return $a->usa == 'Sí';
        });
        $tdocentesusan = $tdocentesusan->count();
        $tdocentesnousan = $sva->filter(function ($a) {
            return $a->usa == 'No';
        });
        $tdocentesnousan = $tdocentesnousan->count();
        $resumen_estadistico=collect([
            ['value' => $tdocentesusan, 'name' => 'Usan el SVA'],
            ['value' => $tdocentesnousan, 'name' => 'No usan el SVA']]);
        $titulos = collect(['Usan el SVA', 'No usan el SVA']);

        if ($request->has('pdf')) {
            return PDF::loadView('app.departamento.sva.print', compact('sva', 'semestres', 'departamentos', 'departamento', 'tdocentesusan', 'tdocentesnousan', 'tdocentes'))->stream();
        }
        return view('app.departamento.sva.show', compact('sva', 'semestres', 'departamentos', 'tdocentesusan', 'tdocentesnousan', 'tdocentes','resumen_estadistico','titulos'));
    }


    public function index($semestre,Request $request)
    {
        abort(403);
        $sva = DB::connection('sqlsrv')->select("EXEC sva.kv_obtener_uso_cda_general ?",[$semestre]);
        $sva = $this->convierteConsultaAObjeto($sva);
        $departamentos=$sva->groupBy('Departamento');
        $tdocentes=$sva->count();
        $tdocentesusan=$sva->where('usa','Sí')->count();
        $tdocentesnousan=$sva->where('usa','No')->count();
        $semestres=Semestre::all();
        $resumen_estadistico=collect([
            ['value' => $tdocentesusan, 'name' => 'Usan el SVA'],
            ['value' => $tdocentesnousan, 'name' => 'No usan el SVA']]);
        $titulos = collect(['Usan el SVA', 'No usan el SVA']);
        if ($request->has('pdf')) {
            return PDF::loadView('app.departamento.sva.print_consolidado', compact('departamentos','tdocentes','tdocentesnousan','tdocentesusan'))->stream();
        }
        return view('app.departamento.sva.index', compact('departamentos','tdocentes','semestres','tdocentesnousan','tdocentesusan','resumen_estadistico','titulos'));
    }



}
