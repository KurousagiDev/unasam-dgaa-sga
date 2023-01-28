<?php

namespace Evaluacion\Http\Controllers;

use App\Departamento;
use Evaluacion\Models\ActualizacionDatos;
use Evaluacion\Models\EntregaDatosMoviles;
use Evaluacion\Models\RenovacionDatosMoviles;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Evaluacion\Models\FeRetornoClases;

class FeRetornoClasesController extends Controller
{
    public function create()
    {
        $entrega = FeRetornoClases::where('encuestado_id', user()->getId())->where('encuestado_type', get_class(user()))->first();
        if (!$entrega) {
            $entrega = new FeRetornoClases();
        }
        // dd($departamentos->first()->provincias->first());
        return view('addons.evaluaciones.fe_retorno_clases.create', compact('entrega'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['encuestado_type'] = get_class(user());
        $data['encuestado_id'] = user()->getId();

        FeRetornoClases::where('encuestado_id', user()->getId())->where('encuestado_type', get_class(user()))->delete();
        FeRetornoClases::create($data);

        return redirect('/');
    }
}
