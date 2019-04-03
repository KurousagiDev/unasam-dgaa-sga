<?php

namespace App\Http\Controllers\Api\Departamento;

use App\DepartamentoAcademico;
use App\Semestre;
use App\Traits\AsignaVariables;
use DB;

use App\Http\Requests\DepartamentoRequest as Request;
use App\Http\Controllers\Controller;

class IntegracionController extends Controller
{

    use AsignaVariables;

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
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $departamento
     * @param $semestre
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit($departamento, $semestre, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = Semestre::findOrFail($semestre);

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_integracion_show ?,?', [$departamento->id, $semestre->Semestre]);

        $cursos = $this->convierteConsultaAObjeto($cursos);
        $cursos = $cursos->groupBy('curso.curso_programado_id');

        $cursos_final = collect([]);
        foreach ($cursos as $hijos) {
            $hijos_final = collect([]);
            foreach ($hijos as $hijo) {
                $hijos_final->push($hijo['hijo']);
            }
            $hijo = $hijos->first()['curso'];
            $hijo['hijos'] = $hijos_final;
            $cursos_final->push($hijo);
        }
        $cursos = $cursos_final;
        return compact('cursos');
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
