<?php

namespace App\Http\Controllers\Api\Maestros;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\Models\Maestros\Lugar;
use Illuminate\Http\Request;
use Session;

class LugarController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return Lugar::all();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('app.lugar.create');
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
			'Lugar' => 'required',
			'Descripcion' => 'required',
			'Activo' => 'required'
		]);
        $requestData = $request->get('item');
        
        Lugar::create($requestData);

        Session::flash('flash_message', 'Lugar added!');

        return redirect('lugar');
    }

    /**
     * Display the specified resource.
     *
     * @param  $lugar
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function show(Request $request, $lugar)
    {

        $lugar = Lugar::findOrFail($lugar);
        if ($request->wantsJson() || $request->ajax()){
            return response([
                'message' => 'Recibido correctamente',
                'item' => $lugar
            ], 200);
        }

        return view('app.lugar.show', compact('lugar'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  $lugar
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, $lugar)
    {
        $lugar = Lugar::findOrFail($lugar);
        if ($request->wantsJson() || $request->ajax()){
            return response([
                'message' => 'Recibido correctamente',
                'item' => $lugar
            ], 200);
        }

        return view('app.lugar.edit', compact('lugar'));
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
			'Lugar' => 'required',
			'Descripcion' => 'required',
			'Activo' => 'required'
		]);
        $requestData = $request->get('item');
        
        $lugar = Lugar::findOrFail($id);
        $lugar->update($requestData);

        if ($request->wantsJson() || $request->ajax()){
            return response([
                'message' => 'Recibido correctamente',
                'item' => $lugar
            ], 200);
        }

        return redirect('lugar');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Lugar $lugar
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy(Lugar $lugar)
    {
        $lugar->delete();

        return response([
            'message' => 'Lugar eliminado'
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
         Lugar::whereIn(Lugar::first()->getKeyName(), $request->get('items'))->delete();

        return response([
            'message' => 'Eliminado correctamente'
        ], 200);
    }
}
