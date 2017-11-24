<?php

namespace App\Http\Controllers\Web\Supervision;

use App\Models\Supervision\Categoria;
use App\Models\Supervision\Pregunta;
use App\Models\Supervision\S07;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class S07Controller extends Controller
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
        $preguntas = Pregunta::where('formato_id', 1)->select('categoria_id')->distinct('categoria_id')->pluck('categoria_id');
        $categorias = Categoria::whereIn('id', $preguntas->toArray())->with('preguntas', 'preguntas.alternativas')->get();

        return view('supervisiones.s07.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $s07 = S07::create($request->all());

        $s07->respuestas()->insert($request->get('respuestas'));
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
