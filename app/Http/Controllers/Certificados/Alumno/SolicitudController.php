<?php

namespace App\Http\Controllers\Certificados\Alumno;

use App\Alumno;
use App\Models\Certificados\Excepcionalidad;
use App\Models\Certificados\Solicitud;
use App\Models\Certificados\Tipo;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class SolicitudController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno)
    {
        return view('certificados.alumno.solicitudes.index', compact('alumno'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function create(Alumno $alumno)
    {
        $tipos = Tipo::get();

        $excepcionalidades = Excepcionalidad::activos()->get();
        $excepcionalidades->map(function ($excepcionalidad) {
            return $excepcionalidad->descripcion = utf8_encode($excepcionalidad->descripcion);
        });

        $alumno->semestre_estudiados = $alumno->rendimientos()->distinct('Semestre')->pluck('Semestre')->count();

        return view('certificados.alumno.solicitudes.create', compact('tipos', 'alumno', 'excepcionalidades'));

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
        return view('app.alumno.certificados.solicitudes.create', compact('datos', 'alumno'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Alumno $alumno, $solicitud)
    {
        $solicitud = Solicitud::findOrFail($solicitud);
        return view('app.alumno.certificados.solicitudes.edit', compact('solicitud', 'alumno'));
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
