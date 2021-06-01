<?php

namespace App\Http\Controllers\Web\Evaluacion;

use App\Departamento;
use App\Models\Evaluacion\ActualizacionDatos;
use App\Models\Evaluacion\EntregaDatosMoviles;
use App\Models\Evaluacion\RenovacionDatosMoviles;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class RenovacionDatosMovilesController extends Controller
{
    public function create()
    {
        $departamentos = Departamento::with('provincias.distritos')->get();
        $entrega = RenovacionDatosMoviles::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->first();
        if (!$entrega) {
            $entrega = new RenovacionDatosMoviles();
        }
        // dd($departamentos->first()->provincias->first());
        return view('evaluaciones.renovacion_datos_moviles.create', compact('departamentos', 'entrega'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['localidad'] = utf8_decode($data['localidad']);
        $data['direccion'] = utf8_decode($data['direccion']);
        $data['centro_poblado'] = utf8_decode($data['centro_poblado']);
        $data['cacerio'] = utf8_decode($data['cacerio']);
        $data['aahh'] = utf8_decode($data['aahh']);
        $data['usuario_type'] = get_class(user());
        $data['usuario_id'] = user()->getId();

        RenovacionDatosMoviles::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->delete();
        RenovacionDatosMoviles::create($data);

        return redirect('/');
    }
}
