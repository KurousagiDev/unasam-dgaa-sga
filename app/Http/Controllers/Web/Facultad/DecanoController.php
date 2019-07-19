<?php

namespace App\Http\Controllers\web\Facultad;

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
    public function aperturados($facultad,$semestre)
    {

    }
}
