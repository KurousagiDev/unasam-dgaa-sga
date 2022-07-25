<?php

namespace Evaluacion\Http\Controllers;

use Evaluacion\Models\AutoevaluacionCampus;
use Evaluacion\Models\AutoevaluacionCampus\Pregunta;
use Evaluacion\Models\NecesidadCapacitacion;
use Illuminate\Http\Request;
use PDF;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Evaluacion\Models\SeguimientoIngresante;
use Evaluacion\Models\ServicioEducativoAlumnoOpcion;
use Evaluacion\Models\ServicioEducativoDocente;
use Evaluacion\Models\ServicioEducativoDocenteOpcion;

class SeguimientoIngresantesController extends Controller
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

        $guardado = SeguimientoIngresante::where('encuestado_id', user()->getId())->where('encuestado_type', get_class(user()))->first();
        if (!$guardado) {
            $guardado = new SeguimientoIngresante();
        }

        $opciones = $this->convierteModelosAObjeto(SeguimientoIngresante\Pregunta::select('id', 'nombre', 'grupo as grupo_int')->get());

        $cualidades = ['responsable', 'emprendedor', 'lider', 'analitico', 'cooperante', 'original', 'adaptativo', 'organizado'];
        $habilidades = [
            ['codigo' => 'metodos_adecuados_estudio', 'nombre' => 'Hábitos y métodos adecuados para el estudio'],
            ['codigo' => 'expresion_oral', 'nombre' => 'Expresión oral con los demás'],
            ['codigo' => 'expresion_escrita', 'nombre' => 'Expresión escrita para entregar informes y trabajos'],
            ['codigo' => 'resolver_problemas', 'nombre' => 'Resolver problemas prácticos y de la vida real'],
            ['codigo' => 'facilidad_razonamiento', 'nombre' => 'Facilidad para el razonamiento numérico'],
            ['codigo' => 'manejo_emociones', 'nombre' => 'Manejo y control de las emociones'],
        ];
        $intereses = [
            ['codigo' => 'lectura', 'nombre' => 'Lectura'],
            ['codigo' => 'culturales', 'nombre' => 'Culturales (cine, teatro, museos, etc.)'],
            ['codigo' => 'deportivas', 'nombre' => 'Deportivas'],
            ['codigo' => 'medio_ambiente', 'nombre' => 'Medio ambiente'],
            ['codigo' => 'artisticas', 'nombre' => 'Artísticas (música, pintura)']
        ];
        $herramientas = [
            ['codigo' => 'word', 'nombre' => 'Word'],
            ['codigo' => 'excel', 'nombre' => 'Excel'],
            ['codigo' => 'power_point', 'nombre' => 'PowerPoint'],
            ['codigo' => 'edicion_audio', 'nombre' => 'Programas de edición de audio y video'],
            ['codigo' => 'edicion_video', 'nombre' => 'Programas de edición de imágenes']
        ];

        return view('addons.evaluaciones.seguimiento.ingresantes.create', compact('opciones', 'guardado', 'cualidades', 'habilidades', 'intereses', 'herramientas'));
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
        SeguimientoIngresante::where('encuestado_id', user()->getId())->where('encuestado_type', get_class(user()))->delete();

        foreach (array_except($respuestas, ['_token']) as $key => $data) {

            if (is_array($respuestas[$key])) {
                foreach ($respuestas[$key] as $k => $r) {
                    $data[$k] = (int)$r;
                }
                $respuestas[$key] = json_encode($data);
            }
        }

        $respuestas['encuestado_id'] = user()->getId();
        $respuestas['encuestado_type'] = get_class(user());
        SeguimientoIngresante::create($respuestas);
        return back();
    }


    public function docentes()
    {
        $opciones = ServicioEducativoDocenteOpcion::whereIn('grupo', [1, 2])->get();

        $guardado = ServicioEducativoDocente::where('trabajador_id', user()->getId())->first();
        if (!$guardado) {
            $guardado = new ServicioEducativoDocente();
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
