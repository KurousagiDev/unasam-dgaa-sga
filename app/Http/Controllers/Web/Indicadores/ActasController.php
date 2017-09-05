<?php

namespace App\Http\Controllers\Web\Indicadores;

use App\Acta;
use App\CursoProgramado;
use App\Formula;
use App\Silabo;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ActasController extends Controller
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
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($semestre)
    {
        $cursos_programados = CursoProgramado::select(DB::raw('COUNT(*) as total, MAX(CursoProgramado) as maximo, MIN(CursoProgramado) as minimo'))
            ->where('Semestre', $semestre)
            //->where('Tipo', '!=', 'H')
            ->first();
        $actas_transferidas = Acta::where('semestre', $semestre)->count();
        $actas_validadas = Acta::where('semestre', $semestre)->where('aprobado', 1)->count();
        $formulas = Formula::whereBetween('curso_programado_id', [$cursos_programados->minimo, $cursos_programados->maximo])
            ->select(DB::raw('COUNT(DISTINCT curso_programado_id) as total'))->first();
        $silabos = Silabo::where('semestre', $semestre)->count();
        $indicadores = (object)[
            'cursos_programados' => $cursos_programados->total,
            'actas_validadas' => $actas_validadas,
            'actas_transferidas' => $actas_transferidas,
            'silabos' => $silabos,
            'formulas' => $formulas->total
        ];
        return view('app.indicadores.actas.show', compact('semestre', 'indicadores'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($semestre)
    {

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

        if (user()->administrador()) {
            dd('AA');
            Acta::findOrFail($id)->delete();
        }
    }
}
