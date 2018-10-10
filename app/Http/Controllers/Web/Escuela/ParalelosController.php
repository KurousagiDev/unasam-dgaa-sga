<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Alumno;
use DB;
use App\Escuela;
use App\Http\Requests\EscuelaRequest as Request;
use App\Http\Controllers\Controller;
use App\Traits\AsignaVariables;

class ParalelosController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_paralelos_index_listar_alumnos ?,?', [
            $escuela->escuela_id, $semestre
        ]);

        $alumnos = $this->convierteConsultaAObjeto(collect($alumnos));

        if ($request->has('solo_activos')) {

        }
        $alumnos = $alumnos->whereLoose('puede_llevar_paralelos', true);
        $escuelas = user()->escuelas;
        return view('app.escuela.paralelos.index', compact('escuela', 'alumnos', 'escuelas'));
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
    public function edit(Escuela $escuela, $alumno, Request $request)
    {
        $alumno = Alumno::findOrFail($alumno);
        if ($alumno->Escuela != $escuela->escuela_id) {
            abort(403);
        }


        return view('app.escuela.paralelos.index', compact('escuela', 'alumnos', 'escuelas'));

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
