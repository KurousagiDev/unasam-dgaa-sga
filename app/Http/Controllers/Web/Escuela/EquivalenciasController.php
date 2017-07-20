<?php

namespace App\Http\Controllers\Web\Escuela;

use DB;
use PDF;
use App\Escuela;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Traits\AsignaVariables;

class EquivalenciasController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $planes = $escuela->curriculas()->orderBy('Curricula', 'Desc')->get();

        $escuelas = user()->escuelas()->orderBy('nombre')->get();

        return view('app.escuela.equivalencias.index', compact('escuela', 'planes', 'escuelas'));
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
    public function show(Escuela $escuela, $curricula, Request $request)
    {
        $this->validate($request, [
            'tipo' => 'in:simple,doble'
        ]);
        $tipo = $this->asignarVariable('tipo', 'simple', $request);
        $sede = $this->inicializarSede($request);

        $cursos = collect(DB::connection('sqlsrv')->select('kw_escuela_equivalencias ?,?,?', array($escuela->escuela_id, $curricula, $tipo == 'simple' ? 'B' : 'C')));

        if ($tipo == 'simple'){
            $cursos->map(function($curso){
                $curso->nombre = utf8_encode($curso->nombre);
                $curso->nombrecurso = utf8_encode($curso->nombrecurso);
                return $curso;
            });
        }
        if ($tipo == 'doble'){
            $cursos->map(function($curso){
                $curso->nombrecursoequivalente1 = utf8_encode($curso->nombrecursoequivalente1);
                $curso->nombrecursoequivalente2 = utf8_encode($curso->nombrecursoequivalente2);
                $curso->nombrecurso = utf8_encode($curso->nombrecurso);
                return $curso;
            });
        }

        return PDF::loadView('app.escuela.equivalencias.show', compact('escuela', 'curricula', 'cursos', 'tipo'))
            ->stream('Equivalencias ' . $tipo . 's - ' . $escuela->nombre . ' - ' . $curricula   . '.pdf');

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
