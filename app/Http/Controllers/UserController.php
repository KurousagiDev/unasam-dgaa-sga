<?php

namespace App\Http\Controllers;

use App\DepartamentoAcademico;
use App\Escuela;
use App\Role;
use App\User;
use Illuminate\Http\Request;

use App\Http\Requests;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $usuarios = User::all();
        return view('auth.users.index', compact('usuarios'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $escuelas = Escuela::all();
        $departamentos = DepartamentoAcademico::all();
        $roles = Role::all();
        return view('auth.users.create', compact('escuelas', 'departamentos', 'roles'));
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
            'username' => 'required',
            'password' => 'required|confirmed'
        ]);
        $datos = $request->all();
        $datos['user_id'] = user()->getName();

        $usuario = User::create($datos);
        $usuario->roles()->sync($request->get('role'));
        $usuario->escuelas()->sync($request->get('escuela'));
        $usuario->departamentos()->sync($request->get('departamento'));

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id, Request $request)
    {
        $usuario = User::findOrFail($id);
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings.semestre');
        return view('auth.users.show', compact('usuario', 'semestre'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $usuario
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit($usuario)
    {
        $usuario = User::findOrFail($usuario);
        $escuelas = Escuela::all();
        $departamentos = DepartamentoAcademico::all();
        $roles = Role::all();
        return view('auth.users.edit', compact('escuelas', 'departamentos', 'roles', 'usuario'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        $datos = $request->all();
        $datos['user_id_update'] = user()->getName();

        $user->update($datos);
        $user->roles()->sync($request->get('role') ?: []);
        $user->escuelas()->sync($request->get('escuela') ?: []);
        $user->departamentos()->sync($request->get('departamento') ?: []);

        return back();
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
