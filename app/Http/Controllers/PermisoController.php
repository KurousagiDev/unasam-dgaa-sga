<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\Permiso;
use App\Role;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Session;

class PermisoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     */
    public function index()
    {
        $permisos = Permiso::orderBy('id')->paginate(15);

        return view('pages.permiso.index', compact('permisos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     */
    public function create()
    {
        return view('pages.permiso.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     */
    public function store(Request $request)
    {


        $permiso = Permiso::create($request->all());
        $permiso->roles()->sync(Role::pluck('id')->toArray());

        Session::flash('flash_message', 'Permiso added!');

        return redirect(route('permiso.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function show($id)
    {
        $permiso = Permiso::findOrFail($id);

        return view('pages.permiso.show', compact('permiso'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit($id)
    {
        $permiso = Permiso::findOrFail($id);

        return view('pages.permiso.edit', compact('permiso'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int $id
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update($id, Request $request)
    {
        
        $permiso = Permiso::findOrFail($id);
        $permiso->update($request->all());

        Session::flash('flash_message', 'Permiso updated!');

        return redirect(route('permiso.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($id)
    {
        Permiso::destroy($id);

        Session::flash('flash_message', 'Permiso deleted!');

        return redirect(route('permiso.index'));
    }
}
