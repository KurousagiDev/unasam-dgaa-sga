<?php

namespace App\Http\Controllers\Web\Misc;

use App\Models\Maestros\Semestre;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class MineduMatriculadosController extends Controller
{
    use AsignaVariables;

    public function matriculados(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $matriculados = collect(DB::connection('sqlsrv')->select('EXEC kw_minedu_matriculados ?', [$semestre]));

        /*   $matriculados->map(function ($matriculado) {
               $matriculado->nombre_carrera = utf8_encode($matriculado->nombre_carrera);
               $matriculado->apellido_paterno = utf8_encode($matriculado->apellido_paterno);
               $matriculado->apellido_materno = utf8_encode($matriculado->apellido_materno);
               $matriculado->nombres = utf8_encode($matriculado->nombres);
               return $matriculado;
           });
        */
        // dd($matriculados->first());
        $semestres = Semestre::orderBy('Semestre', 'Desc')->select('Semestre')->get();
        return view('app.misc.minedu.matriculados', compact('semestre', 'matriculados', 'semestres'));
    }
}
