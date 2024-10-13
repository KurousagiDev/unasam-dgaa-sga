<?php

namespace App\Http\Controllers\Api;

use App\CursoProgramado;
use App\Models\Sga\Departamento\NotificacionIncumplimiento;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class NotificacionIncumplimientoController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'trabajador_id' => 'required',
            'motivo_notificacion' => 'required'
        ]);

        $semestre = $this->inicializarSemestre($request);
        $notificado = $this->asignarVariable('notificado', '1', $request);
        $curso_programado = CursoProgramado::findOrFail(decode($request->get('curso_programado_id')));
        $notificacion = new NotificacionIncumplimiento();

        $notificacion->trabajador_id = $curso_programado->TrabajadorTeoria;
        $notificacion->semestre = $semestre;
        $notificacion->motivo_notificacion = $request->get('motivo_notificacion');
        $notificacion->notificado = $notificado;
        $notificacion->notificador_id = user()->getId();
        $notificacion->notificador_type = get_class(user());
        $notificacion->mensaje = decode($request->get('mensaje'));
        $notificacion->url = decode($request->get('url'));
        $notificacion->corregido = 0;
        $notificacion->curso_programado_id = decode($request->get('curso_programado_id'));
        $notificacion->color = decode($request->get('color'));

        $notificacion->save();
        $notificacion->mensaje = encode($notificacion->mensaje);
        return compact('notificacion');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
