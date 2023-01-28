<?php

namespace App\Http\Controllers\Web\PlanEstudios\Departamento;

use App\Curso;
use App\DepartamentoAcademico;
use App\Models\Sga\ObservacionSumilla;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CursosController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function index($departamento, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $this->authorizeForUser(user(), 'verResumenSumillas', $departamento);
        $grupo = $this->asignarVariable('grupo', 2, $request);
        $cursos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_departamento_listar_cursos ?,?', [$departamento->id, $grupo]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $departamentos = [];

        if (guard() === 'admin') {
            $departamentos = user()->departamentos()->orderBy('nombre')->get();
        }

        return view('addons.plan_estudios.departamentos.cursos.index', compact('departamento', 'cursos', 'departamentos', 'grupo'));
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    public function guardarObservaciones($curso, Request $request)
    {
        $curso = Curso::whereId($curso)->firstOrFail();
        $this->authorizeForUser(user(), 'hacerObservacionesSumillas', $curso);

        $curso->observaciones_sumilla()->create([
            'observacion' => utf8_decode($request->get('observacion')),
            'observador_id' => user()->getId(),
            'observador_type' => get_class(user())
        ]);

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($departamento, $curso, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $curso = Curso::whereId($curso)->firstOrFail();
        $this->authorizeForUser(user(), 'verObservacionesSumillas', $curso);
        return view('addons.plan_estudios.departamentos.cursos.show', compact('departamento', 'curso'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($departamento, $curso, Request $request)
    {
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $curso = Curso::whereId($curso)->firstOrFail();
        $this->authorizeForUser(user(), 'hacerObservacionesSumillas', $curso);

        $observaciones = user()->observaciones_sumilla()->where('curso_id', $curso->id)->get();
        return view('addons.plan_estudios.departamentos.cursos.edit', compact('departamento', 'curso', 'observaciones'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function eliminarObservacion($observacion)
    {

        $observacion = user()->observaciones_sumilla()->findOrFail($observacion);

        if (user()->administrador()) {
            $observacion = ObservacionSumilla::findOrFail($observacion);
        }
        $observacion->delete();

        return back();
    }
}
