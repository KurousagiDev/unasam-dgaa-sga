<?php

namespace App\Http\Controllers\Web\Escuela;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Escuela;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CambioGruposController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela)
    {
        return view('app.escuela.cambio_grupos.index', compact('escuela'));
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
    public function show(Escuela $escuela, $id, Request $request)
    {
        $tipo = $request->has('tipo') ? $request->get('tipo') : 0;

        if ($tipo == 0) {
            $curso = CursoProgramado::where('CursoProgramado', $id)->select('Escuela','Curso','Semestre','Curricula','Seccion')->first();
        }
        if ($tipo == 1) {
            $curso = CursoProgramadoGrupo::where('CursoProgramadoGrupo', $id)->select('Escuela','Curso','Semestre','Curricula','Seccion')->first();
        }
        $curso_json = json_encode($curso);
        return view('app.escuela.cambio_grupos.show', compact('curso','escuela','tipo','curso_json'));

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
