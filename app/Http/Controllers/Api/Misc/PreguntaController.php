<?php

namespace App\Http\Controllers\Api\Misc;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\Models\Misc\Pregunta;
use Illuminate\Http\Request;
use Session;

class PreguntaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $pregunta = Pregunta::all();

        return $pregunta;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('app.misc.pregunta.create');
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
            'item.sondeo_id' => 'required',
            'item.tipo' => 'required',
            'item.titulo' => 'required',
            'item.descripcion' => 'required'
        ]);
        $requestData = $request->get('item');

        $item = Pregunta::create($requestData);

        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $item
            ], 200);
        }

        return redirect('pregunta');
    }

    /**
     * Display the specified resource.
     *
     * @param  $preguntum
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function show(Request $request, $preguntum)
    {

        $preguntum = Pregunta::findOrFail($preguntum);
        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $preguntum
            ], 200);
        }

        return view('app.misc.pregunta.show', compact('preguntum'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  $preguntum
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, $preguntum)
    {
        $preguntum = Pregunta::findOrFail($preguntum);
        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $preguntum
            ], 200);
        }

        return view('app.misc.pregunta.edit', compact('preguntum'));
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
            'sondeo_id' => 'required',
            'tipo' => 'required',
            'titulo' => 'required',
            'descripcion' => 'required'
        ]);
        $requestData = $request->get('item');

        $preguntum = Pregunta::findOrFail($id);
        $preguntum->update($requestData);

        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $preguntum
            ], 200);
        }

        return redirect('pregunta');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Preguntum $preguntum
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy(Preguntum $preguntum)
    {
        $preguntum->delete();

        return response([
            'message' => 'Preguntum eliminado'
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
        Pregunta::whereIn(Pregunta::first()->getKeyName(), $request->get('items'))->delete();

        return response([
            'message' => 'Eliminado correctamente'
        ], 200);
    }
}
