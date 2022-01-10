<?php

namespace Evaluacion\Http\Controllers;

use Evaluacion\Models\AutoevaluacionCampus;
use Evaluacion\Models\AutoevaluacionCampus\Pregunta;
use Evaluacion\Models\NecesidadCapacitacion;
use Illuminate\Http\Request;
use PDF;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Evaluacion\Models\ServicioEducativoAlumno;
use Evaluacion\Models\ServicioEducativoAlumnoOpcion;
use Evaluacion\Models\ServicioEducativoDocente;
use Evaluacion\Models\ServicioEducativoDocenteOpcion;

class ServicioEducativoController extends Controller
{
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
    public function alumnos()
    {
        $opciones = ServicioEducativoAlumnoOpcion::whereIn('grupo', [1, 2, 3, 4])->get();

        $guardado = ServicioEducativoAlumno::where('alumno_id', user()->getId())->first();
        if (!$guardado) {
            $guardado = new ServicioEducativoAlumno();
        }
        return view('addons.evaluaciones.servicio_educativo.create', compact('opciones', 'guardado'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function alumnosStore(Request $request)
    {
        $respuestas = $request->all();
        ServicioEducativoAlumno::where('alumno_id', user()->getId())->delete();

        foreach (array_except($respuestas, ['_token']) as $key => $data) {

            if (is_array($respuestas[$key])) {
                foreach ($respuestas[$key] as $k => $r) {
                    $data[$k] = (int)$r;
                }
                $respuestas[$key] = json_encode($data);
            }
        }

        $respuestas['alumno_id'] = user()->getId();
        ServicioEducativoAlumno::create($respuestas);
        return back();
    }


    public function docentes()
    {
        $opciones = ServicioEducativoDocenteOpcion::whereIn('grupo', [1, 2])->get();

        $guardado = ServicioEducativoDocente::where('trabajador_id', user()->getId())->first();
        if (!$guardado) {
            $guardado = new ServicioEducativoDocente();
        }
        if (user()->getId() == 'SCW323') {
            dd($guardado);
        }

        return view('addons.evaluaciones.servicio_educativo.docentes.create', compact('opciones', 'guardado'));
    }

    public function docentesStore(Request $request)
    {
        $respuestas = $request->all();
        ServicioEducativoDocente::where('trabajador_id', user()->getId())->delete();

        foreach (array_except($respuestas, ['_token']) as $key => $data) {

            if (is_array($respuestas[$key])) {
                foreach ($respuestas[$key] as $k => $r) {
                    $data[$k] = (int)$r;
                }
                $respuestas[$key] = json_encode($data);
            }
        }

        $respuestas['trabajador_id'] = user()->getId();
        ServicioEducativoDocente::create($respuestas);
        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($necesidad)
    {
        $necesidad = NecesidadCapacitacion::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->first();
        if (!$necesidad) {
            $necesidad = new NecesidadCapacitacion();
            return response([
                'flag' => false,
                'necesidad' => $necesidad
            ]);
        }

        //$necesidad->load('cursos', 'funciones');
        $necesidad->comentarios = utf8_encode($necesidad->comentarios);
        $necesidad->cursos = $this->convierteModelosAObjeto($necesidad->cursos()->get());
        $necesidad->funciones = $this->convierteModelosAObjeto($necesidad->funciones()->get());
        return response([
            'flag' => true,
            'necesidad' => $necesidad
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
}
