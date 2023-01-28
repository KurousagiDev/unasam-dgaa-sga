<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\Http\Requests\Alumno\AlumnoRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Alumno\DetalleEstado;
use App\Models\Alumno\Estado;
use App\Models\Audit\Alumno\CambioEstado;

class EstadoController extends Controller
{

    public function __construct()
    {
        $this->middleware('administrador', ['only' => ['edit', 'update', 'destroy', 'store']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @param Alumno $alumno
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno, Request $request)
    {
        $alumno->estados->load('detalle_estado');
        return view('app.alumno.estado.index', compact('alumno'));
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
    public function edit($alumno, Estado $estado)
    {
        $alumno = Alumno::select('alumno','NombreCompleto','Escuela','id','Varon','Activo')->where('alumno', $alumno)->firstOrFail();
        if ($estado->alumno_id != $alumno->getId()) {
            abort(403, 'No puede ver esta pagina');
        }
        $estado->load('detalle_estado');
        $estado->detalle_estado->nombre = utf8_encode($estado->detalle_estado->nombre);
        $estado->detalle_estado->descripcion = utf8_encode($estado->detalle_estado->descripcion);
        $estados_posibles = DetalleEstado::get();
        $estados_posibles->map(function ($e) {
            $e->nombre = utf8_encode($e->nombre);
            $e->descripcion = utf8_encode($e->descripcion);
            return $e;
        });
        return view('app.alumno.estado.edit', compact('alumno', 'estado', 'estados_posibles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Alumno $alumno, Estado $estado)
    {
        if ($estado->alumno_id != $alumno->getId()) {
            abort(403, 'No puede ver esta página');
        }
        CambioEstado::create([
            'alumno_id' => $alumno->codigo,
            'estado_original_id' => $estado->id,
            'podia_matricularse' => $estado->puede_matricularse,
            'estado_nuevo_id' => $request->get('estado_id'),
            'puede_matricularse' => $request->get('puede_matricularse'),
            'user_id' => user()->getId(),
            'user_type' => get_class(user()) 
        ]);
        $estado->update($request->all());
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
