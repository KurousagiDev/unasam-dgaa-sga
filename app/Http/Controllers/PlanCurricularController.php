<?php

namespace App\Http\Controllers;

use App\Curricula;
use App\Escuela;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;


class PlanCurricularController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $curricula = $request->has('curricula') ? $request->get('curricula') : Curricula::vigente($escuela)->Curricula;

        $plan = DB::connection('sqlsrv')->select('exec spIT_CAReportesCurriculares ?,?,?,?', [$escuela->getId(), $curricula, 'A', 'Usako']);

        return PDF::loadView('pages.plancurricular.show', compact('curricula', 'escuela', 'plan'))
            ->setOption('footer-center', 'P-[page]')->stream('Horario - ' . $escuela->abreviatura . '.pdf');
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
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Escuela $escuela, Request $request)
    {
        $curricula = $request->has('curricula') ? $request->get('curricula') : Curricula::vigente($escuela)->Curricula;

        $plan = DB::connection('sqlsrv')->select('exec spIT_CAReportesCurriculares ?,?,?,?', [$escuela->getId(), $curricula, 'A', 'Usako']);

        return PDF::loadView('pages.plancurriculas.show', compact('semestre', 'secciones', 'escuela', 'ciclos'))
            ->setOption('footer-center', 'P-[page]')->stream('Horario - ' . $escuela->abreviatura . '.pdf');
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
