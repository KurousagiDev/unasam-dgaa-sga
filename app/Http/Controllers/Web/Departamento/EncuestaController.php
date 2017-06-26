<?php

namespace App\Http\Controllers\Web\Departamento;

use App\DepartamentoAcademico;
use App\Escuela;
use DB;
use App\Http\Requests\DepartamentoRequest;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class EncuestaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $escuela = $request->get('escuela');
        $departamento = $request->get('departamento');


        $departamentos = user()->departamentos;
        $escuelas = Escuela::where('activo', true)->get();
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings.semestre');

        $docentes = DB::connection('sqlsrv')->table('encuestageneral')->select('docente', 'nombredocente', DB::raw('SUM(valoracion) AS puntaje, (COUNT(*) / 20) AS alumnos'))
            ->where('semestre', $semestre);

        if (isset($escuela)) {
            $docentes = $docentes->where('escuela', $escuela)->groupBy('docente', 'nombredocente');
            $docentes = $docentes->orderBy(DB::raw('SUM(valoracion) / (COUNT(*) / 20)'), 'DESC');
        }
        elseif (isset($departamento)) {
            $docentes = $docentes->where('departamentoacademico', $departamento)->groupBy('docente', 'nombredocente');
            $docentes = $docentes->orderBy(DB::raw('SUM(valoracion) / (COUNT(*) / 20)'), 'DESC');
        }
        else{
            $docentes = $docentes->where('escuela','ASD')->groupBy('docente', 'nombredocente');
        }

        $docentes = collect($docentes->get());

        return view('app.departamento.encuesta.index', compact('departamentos', 'escuelas', 'semestre', 'docentes'));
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
    public function show($departamento, Semestre $semestre, DepartamentoRequest $request)
    {
        $this->validate($request, [
            'tipo' => 'required'
        ]);

        $escuela = $request->has('escuela') ? $request->get('escuela') : '01';
        $departamento = $request->has('departamento') ? $request->get('departamento') : user()->departamentos()->first()->id;
        $sede = '01';
        $tipo_reporte = $request->get('tipo');

        return view('app.departemento.encuesta.index');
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
