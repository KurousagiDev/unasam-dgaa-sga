<?php

namespace App\Http\Controllers\Certificados\Alumno;

use App\Alumno;
use App\Models\Certificados\Excepcionalidad;
use App\Models\Certificados\Solicitud;
use App\Models\Certificados\Tipo;
use Carbon\Carbon;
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
        return view('certificaciones.alumno.solicitudes.index', compact('alumno'));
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

        $excepcionalidades = Excepcionalidad::select('id', 'descripcion', 'descuento')->activos()->get();
        $excepcionalidades->map(function ($excepcionalidad) {
            return $excepcionalidad->descripcion = utf8_encode($excepcionalidad->descripcion);
        });

        $alumno->semestres_estudiados_count = $alumno->rendimientos()->distinct('Semestre')->pluck('Semestre')->count();
        
        return view('certificaciones.alumno.solicitudes.create', compact('tipos', 'alumno', 'excepcionalidades'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Alumno $alumno, Request $request)
    {
        $alumno->update([
            'Direccion' => $request->get('Direccion'),
            'Email' => $request->get('Email'),
            'Celular' => $request->get('Celular')
        ]);
        Solicitud::create([
            'solicitante_type' => 'App\Alumno', 'solicitante_id' => $alumno->getId(),
            'semestre' => config('settings.semestre'), 'monto' => '100', 'cantidad' => $request->get('cantidad'),
            'fecha' => Carbon::now()->toDateTimeString(), 'estado' => 0, 'tipo_id' => $request->get('tipo_id'),
            'excepcionalidad_id' => $request->get('excepcionalidad_id')
        ]);

        return redirect(route('certificados.alumno.solicitudes.index', $alumno->getId()));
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
        return view('certificados.alumno.solicitudes.edit', compact('solicitud', 'alumno'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Alumno $alumno, $solicitud)
    {
        $solicitud = Solicitud::findOrFail($solicitud);
        $solicitud->update($request->all());

        return response(compact('solicitud'), 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Alumno $alumno, $solicitud, Request $request)
    {
        $solicitud = Solicitud::findOrFail($solicitud);
        $solicitud->delete();

        return back();

    }
}
