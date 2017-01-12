<?php

namespace App\Http\Controllers\Certificados\Alumno;

use App\Alumno;
use App\Models\Certificados\Solicitud;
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
        return view('app.alumno.certificados.solicitudes.index', compact('alumno'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function create(Alumno $alumno)
    {
        // $datos = DB::select('CALL mostrar_alum_soli(?)', [user()]);
        $datos = collect();
        $datos->Dni = '74428005';
        $datos->Direccion = 'Prol. Auguto B. Leguia 192';
        $datos->Celular = '987771420';
        $datos->Email = 'usako@nekotoday.com';
        //  dd($datos);
        return view('app.alumno.certificados.solicitudes.create', compact('datos', 'alumno'));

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
