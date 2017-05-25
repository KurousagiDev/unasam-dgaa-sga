<?php

namespace App\Http\Controllers\Web\Departamento;

use App\DepartamentoAcademico;
use App\Models\Maestros\Semestre;
use App\Trabajador;
use DB;
use PDF;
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
    public function index()
    {
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = Semestre::select('Semestre')->get();
//dd($departamentos);kw_departamento_docentes_con_carga
        return view('app.autoridades.director_departamento.carga.index', compact('departamentos', 'semestres'));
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
     * @param Trabajador $trabajador
     * @return \Illumshow.blade.phpinate\Http\Response
     * @internal param int $id
     */
    public function show($departamento, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $docentes = collect(DB::connection('sqlsrv')->select('kw_docente_carga ?,?,?,?,?,?', ['01', $departamento->id,
            $semestre, 'A', '', 'N']))->groupBy('trabajador');

        $docentes->transform(function ($docente) {
            return $docente->groupBy('curso');
        });
        if ($request->has('pdf')) {
            return PDF::loadView('app.autoridades.director_departamento.carga.print', compact('docentes','departamento'))
                ->stream('Carga académica - ' . $departamento->nombre . ' - ' . $semestre . '.pdf');
        }
        return view('app.autoridades.director_departamento.carga.show', compact('docentes','departamento'));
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
     *' '=>* @param  \Illuminate\Http\Request $request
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
