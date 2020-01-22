<?php

namespace App\Http\Controllers\Api\Calidad\Procesos\Indicadores;

use App\Escuela;
use App\Models\Calidad\Indicador;
use App\Models\Calidad\Proceso;
use App\Models\Indicadores\Ingresantes;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AdmisionController extends Controller
{
    use AsignaVariables;
    public function ingresantes (Proceso $proceso, Indicador $indicador, Request $request)
    {
        $indicador->load('periodos','variables');
        $indicador->numerador = implode(' + ' , $indicador->variables->whereLoose('numerador', true)->pluck('nombre')->toArray());
        $indicador->denominador = implode(' + ' , $indicador->variables->whereLoose('numerador', false)->pluck('nombre')->toArray());

        $escuela = $request->get('escuela_id');
        $escuela = Escuela::findOrFail($escuela);
        $semestre = $this->asignarVariable('semestre', '2017-1', $request);
        $resultados = Ingresantes::where('escuela_id', $escuela->id)
            ->where('semestre_ingreso', '>=', $indicador->periodos->min('nombre'))->orderBy('semestre_ingreso')->get();
        $resultados = $this->convierteModelosAObjeto($resultados);

        return compact('proceso','indicador', 'resultados', 'escuela');
    }
}
