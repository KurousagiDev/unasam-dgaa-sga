<?php

namespace App\Http\Controllers\Nivelacion\Departamentos;

use App\Curso;
use App\Models\Maestros\Semestre;
use DB;
use App\DepartamentoAcademico;
use App\PropuestaPreCarga;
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
    public function index($departamento)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        if (!user()->departamentos->contains('id', $departamento->id)) {
            return back();
        }
        $semestre = Semestre::find('2016-2');
        $docentes = collect(DB::connection('sqlsrv')->select('kw_carga_lista_docentes ?,?,?', array('01', $departamento->id, $semestre->Semestre)));

        $docentes->map(function ($trabajador) use ($semestre) {
            $trabajador->carga = collect(DB::connection('sqlsrv')->select('spIT_CAReporteCarga ?,?,?,?,?,?', [
                '01', $trabajador->departamento, $semestre->Semestre, 'C', $trabajador->trabajador, 'N'
            ]));

            return $trabajador;
        });
        return view('app.nivelacion.departamentos.carga.index', compact('docentes'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @param $departamento
     * @return \Illuminate\Http\Response
     * @internal param DepartamentoAcademico $departamentoAcademico
     */
    public function create($departamento)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        if (!user()->departamentos->contains('id', $departamento->id)) {
            return back();
        }
        //dd($departamento);
        $cursos = Curso::activos()
            /*  ->where('antiguo', 0) */
            ->where('DepartamentoAcademico', $departamento->id)->get();
        $cursos->map(function ($curso) {
            $curso->docentes = PropuestaPreCarga::where('escuela_id', $curso->escuela->id)->where('curricula', $curso->Curricula)
                ->where('curso', $curso->Curso)->get();
            return $curso;
        });
        //dd($cursos->take(10));
        return view('app.nivelacion.departamentos.carga.create', compact('cursos'));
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
