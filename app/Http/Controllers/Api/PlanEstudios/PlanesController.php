<?php

namespace App\Http\Controllers\Api\PlanEstudios;

use App\Models\Sga\PlanEstudio;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class PlanesController extends Controller
{
    use AsignaVariables;

    public function datos_generales($plan)
    {
       // DB::connection('sqlsrv')->enableQueryLog();
        $plan = PlanEstudio::with('controldocumentos', 'controlcambios', 'comisionactualizacion')->findOrFail($plan);

        $this->authorizeForUser(user(), 'show', $plan);
        $plan = [
            'denominacion' => $plan->denominacion,
            'codigo' => $plan->codigo,
            'resolucion_aprobacion' => $plan->resolucion_aprobacion,
            'creacion' => $plan->creacion,
            'resoluciones_aprobacion' => $this->convierteModelosAObjeto($plan->resoluciones),
            'control_documentos' => $this->convierteModelosAObjeto($plan->controldocumentos),
            'control_cambios' => $this->convierteModelosAObjeto($plan->controlcambios),
            'comision_actualizacion' => $this->convierteModelosAObjeto($plan->comisionactualizacion),
            'bases_legales' => $this->convierteModelosAObjeto($plan->baseslegales),
            'mision' => $this->convierteModeloAObjeto(collect($plan->mision)),
            'vision' => $this->convierteModeloAObjeto(collect($plan->vision)),
            'justificacion' => $plan->justificacion,
            'fundamentacion_carrera' => $plan->fundamentacion_carrera
        ];
        //dd(DB::connection('sqlsrv')->getQueryLog());
        return compact('plan');
    }
}
