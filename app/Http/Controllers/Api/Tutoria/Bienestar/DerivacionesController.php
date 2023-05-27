<?php

namespace App\Http\Controllers\Api\Tutoria\Bienestar;

use App\Semestre;
use Illuminate\Http\Request;

use DB;
use App\Http\Controllers\Controller;
use App\Models\Tutoria\Seguimiento;

class DerivacionesController extends Controller
{
    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $semestres = $this->listarSemestres();

        $seguimientos = DB::connection('sqlsrv')->select('EXEC tutoria.kw_bienestar_derivaciones_index ?', [$semestre]);
        $semestre = Semestre::select('Semestre as nombre', 'Semestre as id')->where('Semestre', $semestre)->firstOrFail();

        $seguimientos = $this->convierteConsultaAObjeto($seguimientos);

        return compact('semestre', 'semestres', 'seguimientos');
    }


    public function update(Seguimiento $seguimiento, Request $request)
    {
        $seguimiento->atendido = !!$request->atendido;
        $seguimiento->save();

        return $seguimiento;
    }
}
