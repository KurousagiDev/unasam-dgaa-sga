<?php

namespace App\Http\Controllers\Maestros;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\Models\Maestros\Semestre;
use Illuminate\Http\Request;
use Session;

class SemestreController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $semestres = Semestre::all();

        return view('app.semestres.index', compact('semestres'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('app.semestres.create');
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
            'item.Semestre' => 'required',
            'item.Descripcion' => 'required',
            'item.Activo' => 'required'
        ]);
        $requestData = $request->get('item');

        Semestre::create($requestData);

        Session::flash('flash_message', 'Semestre added!');

        return redirect('semestres');
    }

    /**
     * Display the specified resource.
     *
     * @param  Semestre $semestre
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function show(Request $request, $semestre)
    {
        $semestre = Semestre::findOrFail($semestre);
        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $semestre
            ], 200);
        }

        return view('app.semestres.show', compact('semestre'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Semestre $semestre
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, $semestre)
    {
        $semestre = Semestre::findOrFail($semestre);
        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $semestre
            ], 200);
        }

        return view('app.semestres.edit', compact('semestre'));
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
            'item.Semestre' => 'required',
            'item.Descripcion' => 'required',
            'item.Activo' => 'required'
        ]);
        $requestData = $request->get('item');

        $semestre = Semestre::findOrFail($id);
        $semestre->update($requestData);

        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $semestre
            ], 200);
        }

        return redirect('semestres');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Semestre $semestre
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy(Semestre $semestre)
    {
        $semestre->delete();

        return response([
            'message' => 'Semestre eliminado'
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
        Semestre::whereIn(Semestre::first()->getKeyName(), $request->get('items'))->delete();

        return response([
            'message' => 'Eliminado correctamente'
        ], 200);
    }
}
