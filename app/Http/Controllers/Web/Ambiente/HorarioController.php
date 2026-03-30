<?php

namespace App\Http\Controllers\Web\Ambiente;

use PDF;
use App\Escuela;
use App\Http\Requests;
use Illuminate\Http\Request;

use App\Models\Maestros\Ambiente;
use App\Http\Controllers\Controller;
use App\Models\Maestros\AmbienteSemestre;

class HorarioController extends Controller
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
     * @param Ambiente $ambiente
     * @param $semestre
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Ambiente $ambiente, $semestre)
    {
        $sede = '01';
        return PDF::loadView('app.ambiente.horario.show', compact('ambiente', 'semestre', 'sede'))
            ->setPaper('B4', 'landscape')
            ->stream('Horario ambiente - ' . $ambiente->Ambiente . '.pdf');
    }

    public function show2($semestre)
    {
        $ambientes_programados = AmbienteSemestre::where('Semestre', $semestre)->get();
        $ambientes = Ambiente::whereIn('Ambiente', $ambientes_programados->pluck('Ambiente')->toArray())->orderBy('Ambiente')->get();
        $ambientes = Ambiente::where('Ambiente','LIKE','B2%')->orWhere('Ambiente','LIKE','B3%')->orWhere('Ambiente','LIKE','B4%')->orderBy('Ambiente')->get();
        $sede = '01';
        return PDF::loadView('app.ambiente.horario.show2', compact('ambientes', 'semestre', 'sede'))
            ->setOrientation('landscape')
            ->stream('Horarios por ambiente - ' .  $semestre . '.pdf');
    }
    public function show3(Escuela $escuela, $semestre)
    {
        $ambientes_programados = AmbienteSemestre::where('Semestre', $semestre)->where('Escuela', $escuela->escuela_id)->get();
        $ambientes = Ambiente::whereIn('Ambiente', $ambientes_programados->pluck('Ambiente')->toArray())->orderBy('Ambiente')->get();
        $sede = '01';
        return PDF::loadView('app.ambiente.horario.show2', compact('ambientes', 'semestre', 'sede'))
            ->setOrientation('landscape')
            ->stream($escuela->nombre . ' - Horarios por ambiente - ' .  $semestre . '.pdf');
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
