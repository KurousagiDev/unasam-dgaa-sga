<?php

namespace App\Http\Controllers\Web\Evaluacion;

use App\Departamento;
use App\Models\Evaluacion\ActualizacionDatos;
use App\Models\Evaluacion\EntregaDatosMoviles;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class EntregaDatosMovilesController extends Controller
{
    public function create()
    {
        $departamentos = Departamento::with('provincias.distritos')->get();
        $entrega = EntregaDatosMoviles::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->first();
        if (!$entrega) {
            $entrega = new EntregaDatosMoviles();
        }
        // dd($departamentos->first()->provincias->first());
        return view('evaluaciones.entrega_datos_moviles.create', compact('departamentos', 'entrega'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['localidad'] = utf8_encode($data['localidad']);
        $data['direccion'] = utf8_encode($data['direccion']);
        $data['usuario_type'] = get_class(user());
        $data['usuario_id'] = user()->getId();

        EntregaDatosMoviles::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->delete();
        EntregaDatosMoviles::create($data);

        return redirect('/');
    }
}
