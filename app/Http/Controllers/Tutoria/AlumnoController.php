<?php

namespace App\Http\Controllers\Tutoria;

use App\Alumno;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AlumnoController extends Controller
{
    use AsignaVariables;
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
    public function show($alumno)
    {
        $alumno = Alumno::select('NombreCompleto','Varon','alumno','id','Escuela','FechaNacimiento','Direccion','Telefono','Celular','Email','ModalidadIngreso')
            ->where('alumno',$alumno)->firstOrFail();
        $alumno->NombreCompleto = utf8_encode($alumno->NombreCompleto);
        $alumno->ModalidadIngreso = trim($alumno->ModalidadIngreso);
        $alumno->Direccion = utf8_encode($alumno->Direccion);
        $alumno->Email = utf8_encode($alumno->Email);
        $alumno->load('escuela.facultad');
        $alumno->FechaNacimiento = Carbon::parse($alumno->FechaNacimiento)->toDateString();

        return compact('alumno');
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
