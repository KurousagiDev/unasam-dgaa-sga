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
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $semestre = Semestre::get();

        return view('app.semestres.index', compact('semestre'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('app.semestre.create');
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
            'Semestre' => 'required',
            'Descripcion' => 'required',
            'Activo' => 'required'
        ]);
        $requestData = $request->all();

        Semestre::create($requestData);

        Session::flash('flash_message', 'Semestre added!');

        return redirect('semestre');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     *
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $semestre = Semestre::findOrFail($id);

        return view('app.semestre.show', compact('semestre'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     *
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $semestre = Semestre::findOrFail($id);

        return view('app.semestre.edit', compact('semestre'));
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
            'Semestre' => 'required',
            'Descripcion' => 'required',
            'Activo' => 'required'
        ]);
        $requestData = $request->all();

        $semestre = Semestre::findOrFail($id);
        $semestre->update($requestData);

        Session::flash('flash_message', 'Semestre updated!');

        return redirect('semestre');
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
     * Remove a group of resources.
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
