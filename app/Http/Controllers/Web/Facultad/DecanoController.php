<?php

namespace App\Http\Controllers\web\Facultad;

use App\Departamento;
use App\DepartamentoAcademico;
use App\Escuela;
use App\Semestre;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DecanoController extends Controller
{

    public function index($facultad)
    {
        $facultad = user()->facultades()->findOrFail($facultad);
        $Escuelas = user()->escuelas;
        return view('app.facultad.plan.index', compact('Escuelas', 'facultad'));
    }

    public function requeridos($facultad, $semestre)
    {
        $requeridos = DB::connection('sqlsrv')->select('sga.kv_materias_requeridas ? ,?', [$semestre, $facultad]);
        $requeridos = $this->convierteConsultaAObjeto($requeridos);
        $escuelas = Escuela::where('facultad_id', $facultad)->get();
        $facultades = user()->facultades;
        $semestres = Semestre::all();
        return view('app.facultad.materias.materias_escuela', compact('requeridos', 'escuelas', 'facultades', 'semestres'));

    }

    public function aperturadas($facultad, $semestre)
    {
        $requeridos = DB::connection('sqlsrv')->select('sga.kv_materias_solicitadas ? ,?', [$semestre, $facultad]);
        $requeridos = $this->convierteConsultaAObjeto($requeridos);
        $departamentos = DepartamentoAcademico::where('facultad_id', $facultad)->where('activo', 1)->get();
        $facultades = user()->facultades;
        $semestres = Semestre::all();
        return view('app.facultad.materias.materias_departamento', compact('requeridos', 'departamentos', 'facultades', 'semestres'));
    }

    public function distribucion($facultad, $semestre)
    {
        $dist = DB::connection('sqlsrv')->select('sga.kv_distribucion_horarios ? ,?', [$semestre, $facultad]);
        $dist = $this->convierteConsultaAObjeto($dist);
        $escuelas = Escuela::where('facultad_id', $facultad)->get();
        $total = 0;
        $totale=[];
        $escuela=$dist->groupBy('escuela_id');
        foreach ($dist as $d) {
            $total += $d->horas_registradas;
        }

        dd($totale);
        return view('app.facultad.horarios.distribucion', compact('facultad', 'escuelas', 'total'));
    }
}
