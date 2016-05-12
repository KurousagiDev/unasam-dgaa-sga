<?php

namespace App\Http\Controllers;

use App\Trabajador;
use Illuminate\Http\Request;

use App\Http\Requests;

class TrabajadorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
     * @param  Trabajador $trabajador
     * @return \Illuminate\Http\Response
     */
    public function edit(Trabajador $trabajador)
    {
        return view('pages.trabajador.edit')->withTrabajador($trabajador);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Trabajador $trabajador
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Trabajador $trabajador)
    {
        $this->validate($request, [
            'password' => 'confirmed|required',
            'currentPassword' => 'required'
        ]);


        if(trim($trabajador->password) != $request->get('currentPassword')){
            return response([
                'message' => 'El password ingresado no concuerda con su password actual'
            ],403);
        }

        $trabajador->update([
            'password' => $request->get('password')
        ]);

        return response([
            'message' => 'Password cambiado correctamente'
        ],200);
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
