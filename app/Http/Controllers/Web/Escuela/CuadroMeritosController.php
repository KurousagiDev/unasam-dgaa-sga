<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Ciclo;
use App\Escuela;
use DB;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CuadroMeritosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $ciclos = Ciclo::select('Ciclo')->where('Ciclo', 'NOT LIKE', '%E%')->get();
        return view('app.escuela.cuadro_meritos.index', compact('escuela', 'ciclos'));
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
     * @param Escuela $escuela
     * @param $semestre
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Escuela $escuela, $semestre, Request $request)
    {
        $tipo_reporte = $request->has('tipo_reporte') ? $request->get('tipo_reporte') : 1;
        $ciclo = $request->has('ciclo') ? $request->get('ciclo') : 'I';

        $sede = '01';
        switch ($tipo_reporte) {
            case 1:
                $alumnos = DB::connection('sqlsrv')->select('spIT_CACuadroMeritos ?,?,?,?,?', array($sede, $escuela->escuela_id, $semestre, 'g', 'i'));
                $cabecera = "P.P.S"; //promedio por semestre
                $valor = 4;
                $titulo = 'General por semestre';
                break;
            case 2;
                $alumnos = DB::connection('sqlsrv')->select('spIT_CACuadroMeritos ?,?,?,?,?', array($sede, $escuela->escuela_id, $semestre, 'C', $ciclo));
                $cabecera = "P.P.S";
                $valor = 4;
                $titulo = 'General por semestre por ciclo';
                break;
            case 3;
                $alumnos = DB::connection('sqlsrv')->select('spIT_CACuadroMeritos ?,?,?,?', array($sede, $escuela->escuela_id, $semestre, 'A'));
                $cabecera = "P.P.A";
                $valor = 3;
                $titulo = 'Acumulado';
                break;
            case 4;
                $alumnos = DB::connection('sqlsrv')->select('spIT_CACuadroMeritos ?,?,?,?,?', array($sede, $escuela->escuela_id, $semestre, 'b', $ciclo));
                $cabecera = "P.P.A";
                $valor = 3;
                $titulo = 'Acumulado por ciclo';
                break;
            default:
                $alumnos = DB::connection('sqlsrv')->select('spIT_CACuadroMeritos ?,?,?,?,?', array($sede, $escuela->escuela_id, $semestre, 'g', 'i'));
                $cabecera = "P.P.S"; //promedio por semestre
                $valor = 4;
                $titulo = 'General por semestre';
                break;
        }

        array_map(function ($alumno) {
            $alumno->nombrecompleto = utf8_encode($alumno->nombrecompleto);
            $alumno->escuelita = utf8_encode($alumno->escuelita);

            return $alumno;
        }, $alumnos);
        return view('app.escuela.cuadro_meritos.show', compact('alumnos', 'cabecera', 'valor', 'escuela', 'semestre', 'titulo'));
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
