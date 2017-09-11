<?php

namespace App\Http\Controllers\Web\Departamento;

use App\DepartamentoAcademico;
use App\Escuela;
use App\Models\Maestros\Semestre;
use App\Trabajador;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Traits\AsignaVariables;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CargaController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento)
    {
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = Semestre::select('Semestre')->get();
        return view('app.departamento.carga.index', compact('departamentos', 'semestres'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($departamento, Request $request)
    {
       /* if(!user()->administrador()){
        return view('aviso', [
            'mensaje' => 'La programación de carga estará habilitada a partir del día <strong>11 de setiembre</strong>'
        ]);}
       */
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = $this->asignarVariable('semestre', config('settings.semestre'), $request);

        if (!user()->departamentos->contains('id', $departamento->id)) {
            return back();
        }

        $escuelas = Escuela::select('nombre', 'abreviatura', 'escuela_id')->where('activo', 1)->get();
        return view('app.departamento.carga.create', compact('escuelas', 'departamento', 'semestre'));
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
            return PDF::loadView('app.departamento.carga.print', compact('docentes', 'departamento', 'semestre'))
                ->stream('Carga académica - ' . $departamento->nombre . ' - ' . $semestre . '.pdf');
        }
        return view('app.departamento.carga.show', compact('docentes', 'departamento', 'semestre'));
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
