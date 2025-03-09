<?php

namespace App\Http\Controllers\Inasistencia;

use App\Models\Asistencia\Inasistencias;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AsistenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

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
        $inasistencia = Inasistencias::create($request->all());
        if($request->ajax() || $request->wantsJson()){
            return $inasistencia;
        }
        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($trabajador, Request $request)
    {
        if (guard() == 'docente') {
            if ($trabajador != user()->Trabajador) {
                abort(403);
            }
        }
        if ($request->has('consolidado'))
            return view('asistencia.docente.curso.print', ["user" => $trabajador]);


        return view('asistencia.docente.curso.show', ["user" => $trabajador]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Inasistencias $asistencia)
    {
        $asistencia->update($request->all());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Request $request)
    {
        Inasistencias::findOrFail($id)->delete();
        if($request->ajax() || $request->wantsJson()){
            return;
        }
        return back();
    }
}
