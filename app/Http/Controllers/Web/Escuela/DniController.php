<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Escuela;
use App\Models\Alumno\Dni;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class DniController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $escuelas = user()->escuelas()->orderBy('nombre')->get();
        $dnis = Dni::where('semestre', config('settings')->semestre)->where('escuela_id', $escuela->id)
            ->with(['alumno' => function ($query) {
                $query->select('NombreCompleto', 'alumno', 'Dni', 'Email', 'Direccion', 'Telefono', 'Celular', 'FechaNacimiento', 'PaginaWeb');
            }, 'escuela'])->orderBy('revisado','Desc')->get()->groupBy('alumno_id');

        $dnis->map(function ($dni) {
            $dni->alumno = $dni->first()->alumno;

            return $dni;
        });

        return view('app.escuela.dni.index', compact('escuelas', 'escuela', 'dnis'));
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
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param Escuela $escuela
     * @param Dni $dni
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function update(Request $request, Escuela $escuela, $alumno)
    {
        Dni::where('alumno_id', $alumno)->update($request->only(['revisado','validado']));

        return back();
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
