<?php

namespace App\Http\Controllers\Api\Calidad;

use App\Models\Calidad\Proceso;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ProcesosController extends Controller
{
    use AsignaVariables;

    public function index()
    {
        $procesos = user()->procesos_calidad()->withCount('indicadores')->get();
        $procesos = $this->convierteModelosAObjeto($procesos);
        return compact('procesos');
    }
}
