<?php

namespace App\Http\Controllers\Web\Departamento;

use App\DepartamentoAcademico;
use App\Http\Requests\DepartamentoRequest as Request;
use App\Semestre;
use App\Silabo;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Traits\AsignaVariables;
use Illuminate\Support\Facades\DB;

class DepartamentoController extends Controller
{
    use AsignaVariables;
/*
    public function __construct(Requests\DepartamentoRequest $request)
    {
        $this->request = $request;
    }
*/
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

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
    public function show($departamento)
    {

        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $cursos = $departamento->cursos()->programados(config('settings')->semestre)->count() ?: 1;
        $silabos = $departamento->cursos()->programados(config('settings')->semestre)->get()->filter(function ($curso) {
            return Silabo::where('curso', $curso->curso)->where('escuela_id', $curso->escuela)
                ->where('semestre', config('settings')->semestre)->where('curricula', $curso->curricula)->first() ? true : false;
        })->count();

        $semestres = Semestre::select('Semestre')->where('Semestre', '>=', '2015-1')->get();
        $trabajadores = $departamento->trabajadores()->count() ?: 1;
        $cursos_activos = $departamento->cursos()->activos()->count() ?: 1;
        return view('app.departamento.show', compact('departamento', 'cursos', 'silabos', 'semestres', 'trabajadores', 'cursos_activos'));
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
    }
}
