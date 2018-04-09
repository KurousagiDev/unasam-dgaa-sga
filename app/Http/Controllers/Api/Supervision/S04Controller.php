<?php

namespace App\Http\Controllers\Api\Supervision;

use App\Escuela;
use App\Trabajador;
use DB;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class S04Controller extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Escuela $escuela, Request $request)
    {
        $this->validate($request, [
            'docente' => 'required'
        ]);
        $docente = $request->get('docente');
        $tipo = $this->asignarVariable('tipo', 'supervisiones', $request);
        $semestre = $this->inicializarSemestre($request);

        /*
         * Datos del docente
         */
        $trabajador = Trabajador::select('Trabajador', 'NombreCompleto as nombres', 'DepartamentoAcademico')->with('departamento')
            ->where('Trabajador', $docente)->firstOrFail();
        $trabajador->nombres = utf8_encode($trabajador->nombres);

        /*
         * Supervisiones que ya se le hizo
         */
        $supervisiones = $escuela->supervisiones_s04()->where('semestre', $semestre)->where('trabajador_id', $docente)->get();
        $supervisiones->map(function ($supervision) {
            $supervision->tema = utf8_encode($supervision->tema);
            $supervision->observaciones = utf8_encode($supervision->observaciones);
            return $supervision;
        });
        $supervisiones = $supervisiones->keyBy('numero_supervision');

        /*
         * Cursos que dicta en la escuela
         */
        $cursos = collect(DB::connection('sqlsrv')->select('EXEC supervisiones.kw_supervisiones_s04_obten_cursos_docente ?,?,?', [
            $escuela->escuela_id, $semestre, $docente
        ]));

        $cursos->map(function ($curso) {
            return $curso->curso = utf8_encode($curso->curso);
        });

        return compact('supervisiones', 'cursos', 'trabajador');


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
