<?php

namespace App\Http\Controllers\Api\Departamento;

use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CargaController extends Controller
{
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

        $categorias = $docentes->unique('categoria')->pluck('categoria')->zip($colores->take($docentes->unique('categoria')->count())->pluck('descripcion'));
     //   $colores = $colores->slice(count($categorias));
        $condiciones = $docentes->unique('condicion')->pluck('condicion')->zip($colores->take($docentes->unique('condicion')->count())->pluck('descripcion'));
     //   $colores = $colores->slice(count($condiciones));
        $dedicaciones = $docentes->unique('dedicacion')->pluck('dedicacion')->zip($colores->pluck('descripcion'));

        $keys = collect(['nombre', 'color']);
        $condiciones->transform(function ($condicion) use ($keys) {
            return $condicion = $keys->combine($condicion);
        });
        $categorias->transform(function ($categoria) use ($keys) {
            return $categoria = $keys->combine($categoria);
        });
        $dedicaciones->transform(function ($dedicacion) use ($keys) {
            return $dedicacion = $keys->combine($dedicacion);
        });
        //dd($categorias->whereLoose('nombre', 'AUXILIAR')->first());
        $docentes->map(function ($docente) use ($categorias, $condiciones, $dedicaciones) {
            $docente->color_condicion = $condiciones->whereLoose('nombre', $docente->condicion)->first()['color'];
            $docente->color_categoria = $categorias->whereLoose('nombre', $docente->categoria)->first()['color'];
            $docente->color_dedicacion = $dedicaciones->whereLoose('nombre', $docente->dedicacion)->first()['color'];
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
