<?php

namespace App\Http\Controllers\Api\Maestros;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\Maestros\Modulo;
use Illuminate\Http\Request;
use Session;

class ModuloController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $modulo = Modulo::all();

        return $modulo;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('app/maestros.modulo.create');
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
			'item.codigo' => 'required',
			'item.nombre' => 'required'
		]);
        $requestData = $request->get('item');
        
        $item = Modulo::create($requestData);

        if ($request->wantsJson() || $request->ajax()){
            return response([
                'message' => 'Recibido correctamente',
                'item' => $item
            ], 200);
        }

        return redirect('modulo');
    }

    /**
     * Display the specified resource.
     *
     * @param  $modulo
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function show(Request $request, $modulo)
    {

        $modulo = Modulo::findOrFail($modulo);
        if ($request->wantsJson() || $request->ajax()){
            return response([
                'message' => 'Recibido correctamente',
                'item' => $modulo
            ], 200);
        }

        return view('app/maestros.modulo.show', compact('modulo'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  $modulo
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, $modulo)
    {
        $modulo = Modulo::findOrFail($modulo);
        if ($request->wantsJson() || $request->ajax()){
            return response([
                'message' => 'Recibido correctamente',
                'item' => $modulo
            ], 200);
        }

        return view('app/maestros.modulo.edit', compact('modulo'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update($id, Request $request)
    {
        $this->validate($request, [
			'codigo' => 'required',
			'nombre' => 'required'
		]);
        $requestData = $request->get('item');
        
        $modulo = Modulo::findOrFail($id);
        $modulo->update($requestData);

        if ($request->wantsJson() || $request->ajax()){
            return response([
                'message' => 'Recibido correctamente',
                'item' => $modulo
            ], 200);
        }

        return redirect('modulo');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Modulo $modulo
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy(Modulo $modulo)
    {
        $modulo->delete();

        return response([
            'message' => 'Modulo eliminado'
        ],200);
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
         Modulo::whereIn(Modulo::first()->getKeyName(), $request->get('items'))->delete();

        return response([
            'message' => 'Eliminado correctamente'
        ], 200);
    }
}
