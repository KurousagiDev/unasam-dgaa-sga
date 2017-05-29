<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Escuela;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class RiesgoAcademicoController extends Controller
{


    public function __construct(Requests\EscuelaRequest $request)
    {
        $this->request = $request;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->validate($request, [
            'escuelas' => 'required',
            'veces' => 'required',
            'semestre' => 'required',
            'tipo' => 'required|in:A,B,C'
        ]);

        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $escuelas = $request->has('escuelas') ? $request->get('escuelas') : 'all';
        $tipo = $request->has('tipo') ? $request->get('tipo') : 'A';
        if (in_array('all', $escuelas)) {
            $escuelas = Escuela::select('escuela_id')->pluck('escuela_id')->toArray();
        }
        $escuelas = implode($escuelas, ',');

        $veces = $request->has('veces') ? $request->get('veces') : [2,3,4];
        $veces = implode($veces, ',');


        $alumnos = collect(DB::connection('sqlsrv')->select('EXEC kw_escuela_riesgo_academico ?,?,?,?,?', ['2015-1', $semestre, $escuelas, $veces, $tipo]));
        $alumnos->map(function ($alumno) {
            $alumno->facultad = utf8_encode($alumno->facultad);
            $alumno->escuela = utf8_encode($alumno->escuela);
            $alumno->alumno = utf8_encode($alumno->alumno);
            $alumno->curso = utf8_encode($alumno->curso);
            return $alumno;
        });

        return $alumnos;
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
