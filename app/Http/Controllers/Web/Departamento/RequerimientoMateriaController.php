<?php

namespace App\Http\Controllers\Web\Departamento;

use App\DepartamentoAcademico;
use App\Http\Requests\DepartamentoRequest as Request;

use App\Semestre;
use App\Traits\AsignaVariables;
use DB;
use PDF;

use App\Models\Sga\Prematricula\Detalle;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class RequerimientoMateriaController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($departamento, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);

        $semestres = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_requerimiento_materias_index ?, ?, ?', [
            $departamento->id, semestre_adelanto(), existe_semestre_adelanto()
        ]));

        $semestres->map(function ($semestre) {
            $semestre->activo = existe_semestre_adelanto()?($semestre->semestre == semestre_adelanto()):($semestre->semestre == semestre_actual());
            return $semestre;
        });
        
        return view('app.departamento.requerimiento_materias.index', compact('semestres', 'departamento'));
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
    public function show($departamento, $semestre, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        
        $semestre = Semestre::findOrFail($semestre);

        if ($request->has('pdf')) {
            $cursos = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_requerimiento_materias_show_listar_cursos ?,?', [
                $departamento->id, $semestre->Semestre
            ]));
            $filtro_escuela = $this->asignarVariable('escuela_id', '', $request);
            $filtro_solicitados = $this->asignarVariable('solo_solicitados', 0, $request);


            $cursos->map(function ($curso) {
                $curso->curso = utf8_encode($curso->curso);
                $curso->escuela = utf8_encode($curso->escuela);
                $curso->solicitado = $curso->requerimiento_id ? true : false;
                return $curso;
            });

            if ($filtro_escuela != '') {

                $cursos = $cursos->whereLoose('escuela_id', $filtro_escuela);
            }

            if ($filtro_solicitados == 1) {
                $cursos = $cursos->whereLoose('solicitado', 1);
            }


            return PDF::loadView('app.departamento.requerimiento_materias.print', compact('semestre', 'departamento', 'cursos'))
                ->stream('Requerimientos de materias - ' . $departamento->nombre . ' - ' . $semestre->Semestre . '.pdf');
        }
        return view('app.departamento.requerimiento_materias.show', compact('semestre', 'departamento'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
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
        //
    }
}
