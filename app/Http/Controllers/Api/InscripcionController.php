<?php

namespace App\Http\Controllers\Api;

use App\Models\Sga\Inscripcion;
use App\Trabajador;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class InscripcionController extends Controller
{
    public function inscribirse(Request $request)
    {
        $datos = $request->all();
        $this->validate($request, [
            'trabajador_id' => 'required'
        ]);

        $trabajador = Trabajador::findOrFail($request->get('trabajador_id'));

        if (!user()->administrador()) {
            if (user()->getId() != $trabajador->Trabajador) {
                abort(403, 'No tiene permiso para ver este recurso');
            }
        }

        $datos['fecha_inscripcion'] = Carbon::now()->toDateString();
        $inscripciones = !!$trabajador->inscripcion;

        if(!user()->administrador()){
//            abort(403);
        }
        if (!$inscripciones)
            $inscripcion = Inscripcion::create($datos);

        return [
            'inscripcion' => true
        ];

    }
}
