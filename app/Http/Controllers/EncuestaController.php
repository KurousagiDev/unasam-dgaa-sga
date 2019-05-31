<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\Http\Requests\EncuestaRequest;
use App\Rendimiento;
use App\Semestre;
use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Support\Facades\DB;

class EncuestaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno, EncuestaRequest $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        Semestre::findOrFail($semestre);
        $cursos = $alumno->rendimientos($semestre)->get()->load('curso');

        return view('pages.alumno.encuesta.index', compact('alumno', 'semestre', 'cursos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Alumno $alumno, EncuestaRequest $request)
    {
        if (!user()->administrador()) {
           // abort(403, 'El proceso de encuesta docente ha terminado');
        }
        $rendimiento = Rendimiento::findOrFail($request->get('curso'));

        $preguntas = DB::connection('sqlsrv')->select("spIT_CAPreguntas ?,?", array($rendimiento->Semestre, 'N'));

        array_map(function ($pregunta) {
            return $pregunta->descripcion = utf8_encode($pregunta->descripcion);
        }, $preguntas);

        $preguntas = json_encode($preguntas);

        return view('pages.alumno.encuesta.create', compact('alumno', 'rendimiento', 'preguntas'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Alumno $alumno
     * @param EncuestaRequest|Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Alumno $alumno, EncuestaRequest $request)
    {

        if (!user()->administrador()) {
            return response([
             //   'message' => 'Fechas terminadas'
            ], 403);

        }
        $this->validate($request, [
            'preguntas.*.respuesta' => 'required|min:1|max:5|numeric'
        ]);

        $respuestas = $request->get('preguntas');
        dd($request->get('curso'));
        $rendimiento = Rendimiento::findOrFail($request->get('curso'));

        if ($rendimiento->Encuesta) {
            return response([
                'message' => 'No se pueden hacer cambios'
            ], 403);
        }

        $respuestas = array_map(function ($respuesta) use ($rendimiento, $alumno) {
            $respuesta['Sede'] = $rendimiento->Sede;
            $respuesta['Escuela'] = $rendimiento->Escuela;
            $respuesta['Curricula'] = $rendimiento->Curricula;
            $respuesta['Curso'] = $rendimiento->Curso;
            $respuesta['Semestre'] = $rendimiento->Semestre;
            $respuesta['Seccion'] = $rendimiento->Seccion;
            $respuesta['Alumno'] = $alumno->alumno;
            $respuesta['Encuesta'] = $respuesta['encuesta'];
            $respuesta['Pregunta'] = $respuesta['pregunta'];
            $respuesta['Valoracion'] = $respuesta['respuesta'];
            array_forget($respuesta, ['respuesta', 'descripcion', 'encuesta', 'pregunta']);

            return $respuesta;
        }, $respuestas);

        DB::connection('sqlsrv')->table('Respuesta')->insert($respuestas);

        $rendimiento->Encuesta = true;
        $rendimiento->update();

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
