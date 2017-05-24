<?php

namespace App\Http\Controllers\Web\Trabajador;

use App\Models\Maestros\Semestre;
use App\Trabajador;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class TrabajadorController extends Controller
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
        $semestres = Semestre::select('semestre')->get();
        $docentes = collect(DB::connection('sqlsrv')->select('EXEC kw_departamento_docentes_con_carga', [$sede, $departamento, $semestre]));
//dd($departamentos);kw_departamento_docentes_con_carga
        return view('app.trabajador.index', compact('departamentos'));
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
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Trabajador $trabajador)
    {
        $cursos = collect(DB::connection('sqlsrv')->select('spIT_CAReporteCarga ?,?,?,?,?,?', array('01', $trabajador->DepartamentoAcademico,
            config('settings')->semestre, 'C', $trabajador->Trabajador, 'N')))->groupBy('curso');

        $c = 0;
        foreach ($cursos as $curso) {
            $c++;
            $curso->color = DB::connection('sqlsrv')->table('color')->where('color', $c + 11)->first()->descripcion;
        }

        $actividad_semestre = collect(json_decode($trabajador->actividad_semestral(config('settings')->semestre)->first()->contenido));
        $actividad_semestre = $actividad_semestre['actividad']->horas;

        $actividad_semestre = collect([
            ['value' => $actividad_semestre->horas_carga, 'name' => 'Carga'],
            ['value' => $actividad_semestre->horas_preparacion, 'name' => 'Preparación de clases'],
            ['value' => $actividad_semestre->horas_tutoria, 'name' => 'Tutoría y consejería'],
            ['value' => $actividad_semestre->horas_investigacion, 'name' => 'Investigación'],
            ['value' => $actividad_semestre->horas_proyeccion, 'name' => 'Proyección Social'],
            ['value' => $actividad_semestre->horas_cargos, 'name' => 'Cargos directivos'],
            ['value' => $actividad_semestre->horas_autoridades, 'name' => 'Autoridades'],
            ['value' => $actividad_semestre->horas_comision_permanente, 'name' => 'Comisiones Permanentes'],
            ['value' => $actividad_semestre->horas_comision_transitorias, 'name' => 'Comisiones Transitorias'],
            ['value' => $actividad_semestre->horas_capacitacion, 'name' => 'Capacitación'],
            ['value' => $actividad_semestre->horas_produccion, 'name' => 'Producción Intelectual'],
            ['value' => $actividad_semestre->horas_registro_digital, 'name' => 'Registro de información digital'],
            ['value' => $actividad_semestre->horas_elaboracion_digital, 'name' => 'Elaboración de material digital']]);


        return view('app.trabajador.show', compact('trabajador', 'cursos', 'actividad_semestre'));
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
