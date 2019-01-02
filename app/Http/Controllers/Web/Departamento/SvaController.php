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

    public function show($departamento, Request $request)
    {
        $sva = DB::connection('pgsql')->table('sga.kv_view_uso_sva')->where('DepartamentoAcademico', $departamento)->get();
        $sva = $this->convierteConsultaAObjetoSinUTF($sva);
        $departamentos = user()->departamentos;
        $departamento = user()->departamentos()->findOrFail($departamento);
        $tdocentes = $sva->Count();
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

    public function index(Request $request)
    {
        $sva = DB::connection('pgsql')->table('sga.kv_view_uso_sva_general')->get();
        $sva = $this->convierteConsultaAObjetoSinUTF($sva);
        $tdocentes=$sva->sum('num_docentes');
        $tdocentesusan=$sva->sum('usan_sva');
        $tdocentesnousan=$sva->sum('no_usan_sva');
        $resumen_estadistico=collect([
            ['value' => $tdocentesusan, 'name' => 'Usan el SVA'],
            ['value' => $tdocentesnousan, 'name' => 'No usan el SVA']]);
        $titulos = collect(['Usan el SVA', 'No usan el SVA']);
        if ($request->has('pdf')) {
            return PDF::loadView('app.departamento.sva.print_consolidado', compact('sva','tdocentes','tdocentesnousan','tdocentesusan'))->stream();
        }
        return view('app.departamento.sva.index', compact('sva','tdocentes','tdocentesnousan','tdocentesusan','resumen_estadistico','titulos'));
    }


}
