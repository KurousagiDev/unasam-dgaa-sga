<?php

namespace App\Http\Controllers;

use App\Ficha;
use App\Modalidad;
use Illuminate\Http\Request;

use App\Http\Requests;

class FichaSocioeconomicaController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('bienestar');
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            //dd(Ficha::with('alumno')->where('semestre', $request->get('semestre'))->first());
            return response([
                'fichas' => Ficha::with('alumno')->where('semestre', $request->get('semestre'))->take(2)
            ], 200);
        }
        return view('pages.ficha.adminindex')->withFichas(Ficha::all());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Alumno $alumno)
    {

        $modalidades = Modalidad::all();
        return view('pages.ficha.create', compact('modalidades', 'alumno'));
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
    public function show(Ficha $ficha)
    {
        return view('pages.ficha.show', compact('ficha'));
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
     * @param  Ficha $ficha
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Ficha $ficha)
    {
        $this->validate($request, [
            'estado' => 'in:Aprobado,Denegado'
        ]);

        if ($ficha->estado != 'Pendiente') {
            return response([
                'message' => 'La ficha no se puede aprobar pues no esta en estado Pendiente'
            ], 403);
        }

        $ficha->update($request->all());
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

    public function aprobarFicha()
    {

    }
}
