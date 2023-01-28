<?php

namespace Evaluacion\Http\Controllers;

use App\Departamento;
use Evaluacion\Models\ActualizacionPerfil;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class ActualizacionPerfilController extends Controller
{
    public function create()
    {
        $actualizacion = ActualizacionPerfil::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->first();
        if (!$actualizacion) {
            $actualizacion = new ActualizacionPerfil();
        }

        return view('addons.evaluaciones.actualizacion_perfil.create', compact('actualizacion'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['dni'] = utf8_encode($data['dni']);
        $data['apellido_paterno'] = utf8_encode($data['apellido_paterno']);
        $data['apellido_materno'] = utf8_encode($data['apellido_materno']);
        $data['nombres'] = utf8_encode($data['nombres']);
        $data['direccion'] = utf8_encode($data['direccion']);
        $data['ubigeo'] = utf8_encode($data['ubigeo']);
        $data['email'] = utf8_encode($data['email']);
        $data['email_institucional'] = utf8_encode($data['email_institucional']);
        
        $data['usuario_type'] = get_class(user());
        $data['usuario_id'] = user()->getId();

        $slug = implode('-', [
            user()->id, 'dni_actualizado', ActualizacionPerfil::where('usuario_id', user()->id)->where('usuario_type', get_class(user()))->count(), Carbon::now()->timestamp
        ]);
        $data['imagen_dni'] = $slug . '.' . $request->imagen_dni->getClientOriginalExtension();

        $request->imagen_dni->move('res/dnis_actualizados', $slug . '.' . $request->imagen_dni->getClientOriginalExtension());


        ActualizacionPerfil::where('usuario_id', user()->id)->where('usuario_type', get_class(user()))->delete();
        ActualizacionPerfil::create($data);

        return redirect('/');
    }
}
