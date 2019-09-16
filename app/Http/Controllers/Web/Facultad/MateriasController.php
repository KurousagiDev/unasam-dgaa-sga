<?php

namespace App\Http\Controllers\Web\Facultad;

use App\DepartamentoAcademico;
use App\Escuela;
use App\Semestre;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class MateriasController extends Controller
{
    public function requeridos($facultad, $semestre)
    {
        $requeridos = DB::connection('sqlsrv')->select('sga.kv_materias_requeridas ? ,?', [$semestre, $facultad]);
        $requeridos = $this->convierteConsultaAObjeto($requeridos);
        $escuelas = Escuela::where('facultad_id', $facultad)->get();
        $facultades = user()->facultades;
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
        return view('app.facultad.materias.materias_escuela', compact('requeridos', 'escuelas', 'facultades', 'semestres'));

    }

    public function aperturadas($facultad, $semestre)
    {
        $requeridos = DB::connection('sqlsrv')->select('sga.kv_materias_solicitadas ? ,?', [$semestre, $facultad]);
        $requeridos = $this->convierteConsultaAObjeto($requeridos);
        $departamentos = DepartamentoAcademico::where('facultad_id', $facultad)->where('activo', 1)->get();
        $facultades = user()->facultades;
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
        return view('app.facultad.materias.materias_departamento', compact('requeridos', 'departamentos', 'facultades', 'semestres'));
    }
}
