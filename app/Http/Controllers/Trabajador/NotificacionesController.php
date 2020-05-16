<?php

namespace App\Http\Controllers\Trabajador;

use App\Trabajador;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class NotificacionesController extends Controller
{
    use AsignaVariables;
    public function index(Trabajador $trabajador, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $corregido = $this->asignarVariable('corregido', 0, $request);
        $notificaciones = $trabajador->notificaciones_incumplimiento()->where('corregido', $corregido)->where('semestre', $semestre)->with('notificador')->get();
        $notificaciones->map(function ($n){
            return $n->fecha = $n->created_at;
        });
        $notificaciones = $this->convierteModelosAObjeto($notificaciones);
        return view('app.trabajador.notificaciones.index', compact('semestre','notificaciones', 'trabajador'));
    }

    public function update (Trabajador $trabajador, $notificacion, Request $request)
    {
        $notificacion = $trabajador->notificaciones_incumplimiento()->findOrFail($notificacion);
        $notificacion->update($request->all());

        return back();
    }
}
