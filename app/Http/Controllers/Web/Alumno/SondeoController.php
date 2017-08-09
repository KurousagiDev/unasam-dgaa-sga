<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\Models\Alumno\Respuesta;
use App\Models\Misc\Pregunta;
use App\Models\Misc\Sondeo;
use Illuminate\Http\Request;
use Session;

class SondeoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $sondeo = Sondeo::all();

        return view('app.alumno.sondeo.index', compact('sondeo'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create(Alumno $alumno)
    {
        $preguntas = Pregunta::where('sondeo_id', 1)->get();
        $categorias = $preguntas->groupBy('titulo');
        $numero = 1;
        foreach ($categorias as $categoria) {
            $categoria->numero = $numero;
            $numero++;
        }

        $iconos = collect([
            'wand', 'target', 'tag', 'ruler', 'medall-alt', 'comments', 'world', 'ticket', 'panel', 'hummer'
        ]);

        return view('app.alumno.sondeo.create', compact('alumno', 'categorias', 'iconos'));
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
        $respuestas = $request->get('respuesta');

        foreach ($respuestas as $respuesta) {
            Respuesta::create($respuesta);
        }
        return redirect('/');
    }

    /**
     * Display the specified resource.
     *
     * @param  $sondeo
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function show(Request $request, $sondeo)
    {

        $sondeo = Sondeo::findOrFail($sondeo);
        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $sondeo
            ], 200);
        }

        return view('app.alumno.sondeo.show', compact('sondeo'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  $sondeo
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, $sondeo)
    {
        $sondeo = Sondeo::findOrFail($sondeo);
        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $sondeo
            ], 200);
        }

        return view('app.alumno.sondeo.edit', compact('sondeo'));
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
            'codigo' => 'required',
            'nombre' => 'required'
        ]);
        $requestData = $request->get('item');

        $sondeo = Sondeo::findOrFail($id);
        $sondeo->update($requestData);

        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $sondeo
            ], 200);
        }

        return redirect('sondeo');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Sondeo $sondeo
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy(Sondeo $sondeo)
    {
        $sondeo->delete();

        return response([
            'message' => 'Sondeo eliminado'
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
        Sondeo::whereIn(Sondeo::first()->getKeyName(), $request->get('items'))->delete();

        return response([
            'message' => 'Eliminado correctamente'
        ], 200);
    }
}
