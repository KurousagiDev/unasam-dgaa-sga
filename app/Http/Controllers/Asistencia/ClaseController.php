<?php

namespace App\Http\Controllers\Asistencia;

use App\Models\Asistencia\Clase;
use App\Trabajador;
use App\Http\Requests\TrabajadorRequest as Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ClaseController extends Controller
{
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
     * @param Trabajador $trabajador
     * @param Clase $clase
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Trabajador $trabajador, Clase $clase)
    {
        DB::connection('sqlsrv')->insert("exec asistencia.registro_asistencia ?,?,?", [$trabajador->Trabajador, $clase->TipoHora, $clase->id]);

        $alumnos = $clase->alumnos()->select('alumnos.id', 'alumnos.alumno', 'alumnos.NombreCompleto', 'alumnos.Escuela', 'asistencias.estado', 'asistencias.id as asistencia_id')->orderBy('alumnos.NombreCompleto')->get();
        $alumnos->map(function ($alumno) {
            //$alumno->NombreCompleto = utf8_encode($alumno->NombreCompleto);
            $alumno->estado = $alumno->estado == 1;
            $alumno->cargando = false;
            return $alumno;
        });

        return compact('alumnos', 'clase');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Trabajador $trabajador
     * @param Clase $clase
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit(Trabajador $trabajador, Clase $clase, Request $request)
    {
        return view('asistencia.docente.curso.edit', compact('trabajador', 'clase'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param Clase $clase
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function update(Request $request, Trabajador $trabajador, Clase $clase)
    {
        $this->validate($request, [
            'tema' => 'required'
        ]);

        if ($request->get('tema') == $clase->tema) {
            return $clase;
        }

        $clase->update($request->only('tema'));

        return $clase->tema;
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
