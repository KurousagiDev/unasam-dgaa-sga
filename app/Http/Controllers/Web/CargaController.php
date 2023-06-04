<?php

namespace App\Http\Controllers\Web;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\DepartamentoAcademico;
use App\Escuela;
use App\Models\Maestros\Semestre;
use App\Trabajador;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Traits\AsignaVariables;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CargaController extends Controller
{
    use AsignaVariables;

    public function __construct()
    {
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento)
    {
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($departamento, Request $request)
    {

        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = $this->inicializarSemestre($request);

        $clases = (object)[
            'curso_filas' => ':rowspan="obtenerLongitud(curso)" v-if="index3 == 0 && index2 == 0"',
            'seccion_filas' => ':rowspan="seccion.grupos.length != 0 ? seccion.grupos.length : 1" v-if="index3 == 0"',
        ];
        $escuelas = Escuela::select('nombre', 'abreviatura', 'escuela_id')->where('activo', 1)->get();
        return view('app.cargas.create', compact('escuelas', 'departamento', 'semestre', 'clases'));
    }

    public function create_print($departamento, Request $request)
    {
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
     * @return \Illumshow.blade.phpinate\Http\Response
     * @internal param int $id
     */
    public function show($departamento, Request $request)
    {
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
     *' '=>* @param  \Illuminate\Http\Request $request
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
    }
}
