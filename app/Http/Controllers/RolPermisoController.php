<?php

namespace App\Http\Controllers;

use App\Permiso;
use App\PermisoRole;
use Illuminate\Http\Request;
use App\Role;

use App\Http\Requests;

class RolPermisoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Role $rol
     * @return \Illuminate\Http\Response
     */
    public function index(Role $rol)
    {
        $permisos = $rol->permisos()->orderBy('id', 'Asc')->get();
        //dd($permisos->first());
        return view('pages.rol.permiso.index', compact('permisos', 'rol'));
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
        //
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
     * @param Role $rol
     * @param Permiso $permiso
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function update(Request $request, Role $rol, Permiso $permiso)
    {

        $permiso_role = PermisoRole::where('role_id', $rol->id)->where('permiso_id', $permiso->id)->first();
        $permiso_role->update([
            'permitido' => !$request->get('permitido')
        ]);

        return response([
            'mensaje' => 'Completado'
        ], 200);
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
