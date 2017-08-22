<?php

namespace App\Http\Controllers\Api\Alumno;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\Models\Alumno\Respuesta;
use Illuminate\Http\Request;
use Session;

class RespuestaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $respuesta = Respuesta::all();

        return $respuesta;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('app/alumno.respuesta.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'item.alumno_id' => 'required',
            'item.semestre' => 'required',
            'item.pregunta_id' => 'required',
            'item.respuesta' => 'required'
        ]);
        $requestData = $request->get('item');

        $item = Respuesta::create($requestData);

        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $item
            ], 200);
        }

        return redirect('respuesta');
    }

    /**
     * Display the specified resource.
     *
     * @param  $respuesta
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function show(Request $request, $respuesta)
    {

        $respuesta = Respuesta::findOrFail($respuesta);
        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $respuesta
            ], 200);
        }

        return view('app/alumno.respuesta.show', compact('respuesta'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  $respuesta
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, $respuesta)
    {
        $respuesta = Respuesta::findOrFail($respuesta);
        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $respuesta
            ], 200);
        }

        return view('app/alumno.respuesta.edit', compact('respuesta'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int $id
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update($id, Request $request)
    {
        $this->validate($request, [
            'alumno_id' => 'required',
            'semestre' => 'required',
            'pregunta_id' => 'required',
            'respuesta' => 'required'
        ]);
        $requestData = $request->get('item');

        $respuesta = Respuesta::findOrFail($id);
        $respuesta->update($requestData);

        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $respuesta
            ], 200);
        }

        return redirect('respuesta');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Respuesta $respuesta
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy(Respuesta $respuesta)
    {
        $respuesta->delete();

        return response([
            'message' => 'Respuesta eliminado'
        ], 200);
    }

    /**
     * Remove a group of resources from storage.
     *
     * @param  Request $request
     *
     * @return Response
     */
    public function delete(Request $request)
    {
        Respuesta::whereIn(Respuesta::first()->getKeyName(), $request->get('items'))->delete();

        return response([
            'message' => 'Eliminado correctamente'
        ], 200);
    }
}
