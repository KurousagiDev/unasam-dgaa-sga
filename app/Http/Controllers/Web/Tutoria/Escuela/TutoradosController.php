<?php

namespace App\Http\Controllers\Web\Tutoria\Escuela;

use App\Escuela;
use App\Http\Requests\EscuelaRequest as Request;
use App\Http\Controllers\Controller;
use DB;
use PDF;

class TutoradosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        return view('tutoria.escuela.tutorados.index', compact('escuela', 'semestre'));
    }

    public function migrar(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        return view('tutoria.escuela.tutorados.migrar', compact('escuela', 'semestre'));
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
    public function show(Escuela $escuela, $semestre, Request $request)
    {
        $alumnos = DB::connection('sqlsrv')->select('EXEC tutoria.kw_escuela_tutorados_index_listar_alumnos ?,?', [
            $escuela->id, $semestre
        ]);

        $alumnos = $this->convierteConsultaAObjeto($alumnos);

        return PDF::loadView('tutoria.escuela.tutorados.show', compact('alumnos', 'escuela', 'semestre'))
            ->stream('Tutorados - ' . $escuela->nombre . ', ' . $semestre);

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
