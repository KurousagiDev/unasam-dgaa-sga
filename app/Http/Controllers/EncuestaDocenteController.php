<?php

namespace App\Http\Controllers;

use App\Encuesta;
use App\Models\Alumno\Colegio;
use Illuminate\Http\Request;

use App\Http\Requests;

class EncuestaDocenteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (guard() == 'alumno') {
            /**
             * Arqueo, Medicas y Derecho
             */
            $colegios = Colegio::where('activo', 1)->orderBy('ColegioProcedencia', 'Desc')->get();
            return view('pages.encuesta_alumno', compact('colegios'));
        }
        if (guard() == 'admin') {
            return view('pages.encuesta_admin');
        }
        return view('pages.encuesta');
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

       /* if (guard() == 'alumno') {
            user()->update([
                'ColegioProcedencia' => $request->get('ColegioProcedencia')
            ]);
        }*/
        Encuesta::create([
            'user' => user()->getId(),
            'completado' => true
        ]);

        return redirect('/');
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
    public function update(Request $request, $id)
    {
        //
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
