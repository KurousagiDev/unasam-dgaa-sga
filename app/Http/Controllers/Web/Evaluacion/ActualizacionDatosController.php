<?php

namespace App\Http\Controllers\Web\Evaluacion;

use App\Departamento;
use App\Models\Evaluacion\ActualizacionDatos;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ActualizacionDatosController extends Controller
{
    public function create()
    {
        $departamentos = Departamento::with('provincias.distritos')->get();
       // dd($departamentos->first()->provincias->first());
        return view('evaluaciones.actualizacion_datos.create', compact('departamentos'));
    }

    public function store (Request $request)
    {
        $data = $request->all();
        $data['cacerio'] = utf8_encode($data['cacerio']);
        $data['direccion'] = utf8_encode($data['direccion']);
        $data['modificado'] = true;
        $data['usuario_type'] = get_class(user());
        $data['usuario_id'] = user()->getId();

        ActualizacionDatos::where('usuario_id', user()->id)->where('usuario_type', get_class(user()))->delete();
        ActualizacionDatos::create($data);
        if(guard() != 'admin'){
            user()->update([
                'Dni' => $data['Dni'],
                'Email' => $data['Email'],
                'correo_institucional' => $data['correo_institucional'],
                'Celular' => $data['Celular'],
            ]);
        }
        return redirect('/');
    }
}
