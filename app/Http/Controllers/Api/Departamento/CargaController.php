<?php

namespace App\Http\Controllers\Api\Departamento;

use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CargaController extends Controller
{
    public function __construct(Requests\TrabajadorRequest $request)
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
        $departamento = $request->get('departamento');
        $semestre = $request->get('semestre');
        $sede = '01';

        $colores = collect(DB::connection('sqlsrv')->table('color')->where('color', '>', '25')->get());
        $docentes = collect(DB::connection('sqlsrv')->select('EXEC kw_departamento_docentes_con_carga ?,?,?', [$sede, $departamento, $semestre]));

        $condiciones = $docentes->unique('condicion')->pluck('condicion')->zip($colores->take($docentes->unique('condicion')->count())->pluck('descripcion'));

        $keys = collect(['nombre', 'color']);
        $condiciones->transform(function ($condicion) use ($keys) {
            return $condicion = $keys->combine($condicion);
        });

        $docentes->map(function ($docente) use ($condiciones) {
            $docente->color_condicion = $condiciones->whereLoose('nombre', $docente->condicion)->first()['color'];
            return $docente;
        });
        return $docentes;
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
