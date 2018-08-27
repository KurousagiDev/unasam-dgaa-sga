<?php

namespace App\Http\Controllers;

use App\Trabajador;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;

class AperturaSemestreController extends Controller
{
    use AsignaVariables;

    public function semestre(Request $request)
    {
        list($sede, $semestre) = $this->recolectarParametros($request);
        $docentes = Trabajador::findOrFail('EFC432');

        dd($docentes->horarios_prohibidos('2018-1')->get());
    }
}
