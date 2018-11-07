<?php

namespace App\Http\Controllers\Escuela;

use App\Escuela;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SuspensionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('app.admin.suspension_general');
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
    public function show(Escuela $escuela, Request $request)
    {
        $escuelas = user()->escuelas;
        return view('app.escuela.suspension.index', compact('escuela', 'escuelas'));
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
        $this->validate($request, [
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
            'motivo' => 'required'
        ]);

        $fechaini = Carbon::parse($request->get('fecha_inicio'))->format('Y-m-d H:i:s');
        $fechafin = Carbon::parse($request->get('fecha_fin'))->format('Y-m-d H:i:s');

        if ($request->get('motivo') == 'Otro') {

            $motivo = $request->get('otro');
            DB::connection('sqlsrv')->update("exec asistencia.cr_registrar_suspension_de_clases ?,?,?,?",
                [$id, $motivo, $fechaini, $fechafin]);
            return 'Completado';

        } else {
            $motivo = $request->get('motivo');
            DB::connection('sqlsrv')->update("exec asistencia.cr_registrar_suspension_de_clases ?,?,?,?",
                [$id, $motivo, $fechaini, $fechafin]);

            return 'Completado';
        }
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

    public function suspender_general(Request $request)
    {
        $this->validate($request, [
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
            'motivo' => 'required'
        ]);

        $fechaini = Carbon::parse($request->get('fecha_inicio'))->format('Y-m-d H:i:s');
        $fechafin = Carbon::parse($request->get('fecha_fin'))->format('Y-m-d H:i:s');


        if ($request->get('motivo') == 'Otro') {
            $motivo = $request->get('otro');

            DB::connection('sqlsrv')->update("exec asistencia.cr_registrar_suspension_general ?,?,?",
                [$motivo, $fechaini, $fechafin]);

            return 'Completado';

        } else {
            $motivo = $request->get('motivo');
            DB::connection('sqlsrv')->update("exec asistencia.cr_registrar_suspension_general ?,?,?",
                [$motivo, $fechaini, $fechafin]);

            return 'Completado';
        }
    }
}
