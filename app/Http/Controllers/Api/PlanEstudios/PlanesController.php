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
        $plan = PlanEstudio::with('controldocumentos', 'controlcambios', 'comisionactualizacion')->findOrFail($plan);

        $this->authorizeForUser(user(), 'show', $plan);

        $plan = [
            'denominacion' => $plan->denominacion,
            'codigo' => $plan->codigo,
            'resolucion_aprobacion' => $plan->resolucion_aprobacion,
            'creacion' => $plan->creacion,
            'resoluciones_aprobacion' => $this->convierteModelosAObjeto($plan->resoluciones),
            'control_documentos' => $this->convierteModelosAObjeto($plan->controldocumentos),
            'control_cambios' => $this->convierteModelosAObjeto($plan->control_cambios),
            'comision_actualizacion' => $this->convierteModelosAObjeto($plan->comisionactualizacion),
        ];

        return compact('plan');
    }
}
