<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CambioPasswordController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno)
    {

        return view('app.alumno.password.index', compact('alumno'));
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
    public function store(Alumno $alumno, Request $request)
    {

        $this->validate($request, [
            'password' => 'confirmed|required',
            'currentPassword' => 'required'
        ]);


        if (trim($alumno->password) != $request->get('currentPassword')) {
            return response([
                'message' => 'El password ingresado no concuerda con su password actual',
                'paccword' => $alumno->password
            ], 403);
        }

        $alumno->update([
            'password' => $request->get('password')
        ]);

        return response([
            'message' => 'Password cambiado correctamente'
        ], 200);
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
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Alumno $alumno)
    {
        dd($request->all());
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
