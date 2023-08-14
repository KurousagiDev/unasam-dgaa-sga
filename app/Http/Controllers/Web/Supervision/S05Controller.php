<?php

namespace App\Http\Controllers\Web\Supervision;

use App\DepartamentoAcademico;
use App\Escuela;
use App\Models\Asistencia\Clases;
use App\Models\Supervision\S05;
use App\Trabajador;
use App\Traits\AsignaVariables;
use App\Http\Requests\DepartamentoRequest as Request;
use Carbon\Carbon;
use PDF;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Supervision\Pregunta;
use App\Models\Supervision\Respuesta;

class S05Controller extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index($departamento, Request $request)
    {
        /*   $departamento = DepartamentoAcademico::findOrFail($departamento);
           $semestre = $this->inicializarSemestre($request);

           $docentes = DB::connection('sqlsrv')->select('EXEC supervisiones.kw_departamento_docentes_index ?,?', [$departamento->id, $semestre]);

           dd($docentes);
           return view('supervisiones.S05.index', compact('docentes'));
        */
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $semestre = $this->inicializarSemestre($request);
        $supervisiones = DB::connection('sqlsrv')->select('EXEC supervisiones.kw_S05_index ?,?', [$departamento->id, $semestre]);
        $supervisiones = $this->convierteConsultaAObjeto($supervisiones);
        list($departamentos, $semestres) = $this->inicializarSelectorDepartamentos();
        return view('supervisiones.S05.index', compact('supervisiones', 'semestre', 'departamentos', 'semestres', 'departamento'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($departamento, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $cursos = DB::connection('sqlsrv')->select("exec supervisiones.kw_encuentra_clases_ahora ?,?", [$semestre, $departamento]);
        $cursos = collect($cursos);
        $cursos = $this->convierteConsultaAObjeto($cursos);
        $cursos->map(function ($curso) {
            $curso->fecha_inicio = Carbon::parse($curso->fecha_inicio)->format('h:i A');
            $curso->fecha_fin = Carbon::parse($curso->fecha_fin)->format('h:i A');
            //$curso->supervisado = false;
            return $curso;
        });
        return view('supervisiones.s05.create', compact('cursos', 'semestre', 'departamento'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $datos = $request->get('supervision');
        $datos['fecha'] = $datos['fecha'] . ' ' . $datos['hora'];

        $clase = Clases::findOrFail($request->get('clase_id'));
        $datos['semestre'] = $clase->sesion->semestre;
        $datos['ambiente_id'] = $clase->ambiente;
        $datos['departamento_id'] = $clase->sesion->curso_programado->datoscurso->DepartamentoAcademico;
        $datos['supervisor_type'] = get_class(user());
        $datos['supervisor_id'] = user()->getId();
        $datos['trabajador_id'] = $clase->sesion->trabajador_id;
        array_forget($datos, 'hora');
        $datos['clase_id'] = $clase->id;

        $s05 = S05::create($datos);

        foreach ($request->get('preguntas') as $pregunta) {
            Respuesta::create([
                'alternativa_id' => $pregunta['alternativa_id'],
                'pregunta_id' => $pregunta['id'],
                'formato_id' => $s05->id,
                'formato_type' => get_class($s05)
            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($departamento, $clase, Request $request)
    {
        $sede = $this->inicializarSede($request);
        $departamento = DepartamentoAcademico::findOrFail($departamento);
        $clase = Clases::findOrFail($clase);
        $curso = $clase->sesion->curso_programado->datoscurso;
        $semestre = $this->inicializarSemestre($request);
        $docente = $clase->sesion->curso_programado->trabajador;

        $preguntas = Pregunta::select('descripcion', 'numero', 'id')->where('formato_id', 3)->with('alternativas')->get();

        $preguntas->map(function ($p) {
            return $p->alternativa_id = $p->alternativas->first()->id;
        });
        // dd($docentes);
        //  $docentes = Trabajador::select('NombreCompleto as nombres', 'Trabajador as id')->whereIn('Trabajador', $docentes->all())->get();

        return view('supervisiones.s05.edit', compact('docente', 'departamento', 'curso', 'clase', 'preguntas'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy()
    {
    }
}
