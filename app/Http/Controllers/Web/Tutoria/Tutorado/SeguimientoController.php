<?php

namespace App\Http\Controllers\Web\Tutoria\Tutorado;

use App\Models\Tutoria\Seguimiento;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Tutoria\Tutorado;
use PDF;

class SeguimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Tutorado $tutorado
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Tutorado $tutorado, Request $request)
    {
        return view('tutoria.tutorado.seguimientos.index', compact('tutorado'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Tutorado $tutorado, Request $request)
    {
        $numero = $tutorado->seguimientos()->max('numero_sesion');
        $numero = $numero ? $numero + 1 : 1;
        return view('tutoria.tutorado.seguimientos.create', compact('tutorado', 'numero'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Tutorado $tutorado, Request $request)
    {
        $tutorado->seguimientos()->create($request->all());
        return redirect(route('tutoria.tutorado.seguimientos.index', $tutorado));
    }

    /**
     * Display the specified resource.
     *
     * @param Tutorado $tutorado
     * @param Seguimiento $seguimiento
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Tutorado $tutorado, $seguimiento, Request $request)
    {
        $seguimiento = Seguimiento::findOrFail($seguimiento);


        if ($request->has('pdf'))
            return PDF::setPaper('a4')->loadView('tutoria.tutorado.seguimientos.print', compact('tutorado', 'seguimiento'))->stream();

        return view('tutoria.tutorado.seguimientos.show', compact('tutorado', 'seguimiento'));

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
