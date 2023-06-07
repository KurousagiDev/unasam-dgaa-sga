<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Escuela;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CursosVirtualesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function index(Escuela $escuela, Request $request)
    {
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $curricula = $escuela->curriculas()->orderBy('Vigente', 'desc')->firstOrFail();
        $curricula = $this->asignarVariable('curricula', $curricula->Curricula, $request);
        $curriculas = $escuela->curriculas()->orderBy('Vigente', 'desc')->orderBy('Curricula')->get();

        $this->authorizeForUser(user(), 'ver_cursos_virtuales', $escuela);

        $semestre = $this->inicializarSemestreAdelantado();
        
        return view('app.escuela.cursos_virtuales.index', compact('escuela', 'curricula', 'escuelas', 'curriculas', 'semestre'));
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
