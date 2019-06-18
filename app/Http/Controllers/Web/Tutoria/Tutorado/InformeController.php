<?php

namespace App\Http\Controllers\Web\Tutoria\Tutorado;

use App\Models\Tutoria\Dificultad;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Tutoria\Tutorado;

class InformeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Tutorado $tutorado, Request $request)
    {
        return view('tutoria.tutorado.informes.index', compact('tutorado'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Tutorado $tutorado, Request $request)
    {
        $dificultades = Dificultad::get();
        $dificultades = $this->convierteConsultaAObjeto($dificultades->toArray());

        return view('tutoria.tutorado.informes.create', compact('tutorado', 'dificultades'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Tutorado $tutorado, Request $request)
    {
        $informe = $tutorado->informes()->create($request->all());
        $informe->dificultades()->sync(explode(',', $request->get('dificultades')));

        return redirect(route('tutoria.tutorado.informes.index', $tutorado));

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
