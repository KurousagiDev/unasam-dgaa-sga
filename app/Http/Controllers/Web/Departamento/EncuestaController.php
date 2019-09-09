<?php

namespace App\Http\Controllers\Web\Departamento;

use App\DepartamentoAcademico;
use App\Escuela;
use App\Semestre;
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

        // $docentes = DB::connection('sqlsrv')->table('encuestageneral')->select('docente', 'nombredocente', DB::raw('SUM(valoracion) AS puntaje, (COUNT(*) / 20) AS alumnos'))
        //      ->where('semestre', $semestre);
        $encuestas = DB::connection('sqlsrv')->select('EXEC sga.kw_departamento_encuesta ?,?', [$semestre, $departamento]);


        $docentes = collect([]);
        foreach ($encuestas as $key => $campo) {
            $array = [];
            foreach ($campo as $key => $value) {
                $valor = utf8_encode($value);
                array_set($array, $key, $valor);
            }
            $docentes->push($array);
        }

        $criterios = collect([]);
        if ($docentes->count() > 0) {
            foreach ($docentes->first() as $key => $item) {
                if ($key != 'datos') {
                    $criterios->push($key);
                }
            }
        }
        $criterios = $criterios->sort();

        $docentes->transform(function ($docente) {

            $docente['datos']['label'] = $this->calificacionEncuesta($docente['datos']['promedio'])->label;

            $docente['datos']['calificacion'] = $this->calificacionEncuesta($docente['datos']['promedio'])->calificacion;

            return $docente;
        });

        $semestres = Semestre::where('Semestre','>','2000-1')->orderBy('Semestre', 'Desc')->select('Semestre')->get();
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        return view('app.departamento.encuesta.index', compact('criterios', 'departamentos', 'escuelas', 'semestre', 'docentes', 'semestres', 'departamento'));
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

    private function calificacionEncuesta($promedio)
    {
        switch ($promedio) {
            case $promedio >= 90:
                $calificacion = ['label' => 'success', 'calificacion' => 'Sobresaliente'];
                break;
            case $promedio >= 80:
                $calificacion = ['label' => 'mint', 'calificacion' => 'Muy bueno'];
                break;
            case $promedio >= 65:
                $calificacion = ['label' => 'info', 'calificacion' => 'Bueno'];
                break;
            case $promedio >= 50:
                $calificacion = ['label' => 'warning', 'calificacion' => 'Regular'];
                break;
            case $promedio >= 25:
                $calificacion = ['label' => 'danger', 'calificacion' => 'Malo'];
                break;
                deafult:
                $calificacion = ['label' => 'dark', 'calificacion' => 'Muy Malo'];
                break;
        }
        return (object)$calificacion;
    }
}
