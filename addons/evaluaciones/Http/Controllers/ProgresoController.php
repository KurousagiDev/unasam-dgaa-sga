<?php

namespace Evaluacion\Http\Controllers;

use Evaluacion\Models\Evaluacion;
use Evaluacion\Models\Pregunta;
use Evaluacion\Models\Progreso;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ProgresoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $progresos = Progreso::where('usuario_id', user()->getId())->get();
        return view('addons.evaluaciones.progreso.index', compact('progresos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        //  return redirect('/');

        $this->validate($request, [
            'evaluacion' => 'required'
        ]);

        $evaluacion = Evaluacion::findOrFail($request->get('evaluacion'));
        $progresos = Progreso::where('evaluacion_id', $request->get('evaluacion'))->where('usuario_type', get_class(user()))
            ->where('usuario_id', user()->getId())->get()->count();

        if ($progresos >= 2) {
            return abort(403, 'No quedan más intentos');
        }

        return view('addons.evaluaciones.progreso.create', compact('evaluacion','progresos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $this->validate($request, [
            'evaluacion' => 'required'
        ]);

        $progresos = Progreso::where('evaluacion_id', $request->get('evaluacion'))->where('usuario_type', get_class(user()))
            ->where('usuario_id', user()->getId())->get();


        if ($progresos->count() >= 2) {
            return abort(403, 'No quedan más intentos');
        }

        Progreso::where('evaluacion_id', $request->get('evaluacion'))->where('usuario_type', get_class(user()))
            ->where('usuario_id', user()->getId())->update(['terminado' => true]);

        $evaluacion = Evaluacion::findOrFail($request->get('evaluacion'));
        $preguntas = $evaluacion->preguntas()->select('id')->pluck('id')->shuffle();
        $progreso = $evaluacion->progresos()->create([
            'usuario_type' => get_class(user()),
            'usuario_id' => user()->getId(),
            'preguntas_pendientes' => json_encode($preguntas->take($evaluacion->preguntas_responder?$evaluacion->preguntas_responder:$evaluacion->preguntas->count())),
            'preguntas_respondidas' => json_encode([]),
            'terminado' => false,
            'estado' => 'comenzado',
            'hora_fin' => Carbon::now()->addMinutes(10)->toDateTimeString()
        ]);

        return redirect(route('evaluaciones.progreso.edit', [$progreso, 'pregunta' => 0]));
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
     * @param Progreso $progreso
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit(Progreso $progreso, Request $request)
    {

        if (!user()->administrador()) {
            if (user()->getId() != $progreso->usuario_id || $progreso->finalizado) {
                return abort(403, 'No quedan más intentos');
            }
        }

        $preguntas_pendientes = collect(json_decode($progreso->preguntas_pendientes));
        $siguiente_pregunta = $request->has('pregunta') ? $request->get('pregunta') : 0;
        $pregunta = $preguntas_pendientes->get($siguiente_pregunta);
        $numero_pregunta = $preguntas_pendientes->search($pregunta) ? $preguntas_pendientes->search($pregunta) : 0;

        if (!$pregunta) {
            $progreso->load('respuestas.alternativa','respuestas.pregunta');
            return view('addons.evaluaciones.progreso.finalizar', compact('progreso'));
        }

        $pregunta = Pregunta::findOrFail($pregunta);

        $respuesta = $progreso->respuestas()->where('pregunta_id', $pregunta->id)->first();
        $respuesta = $respuesta ? $respuesta->alternativa_id : 'Sin alternativa disponible';

        return view('addons.evaluaciones.progreso.edit', compact('pregunta', 'progreso', 'preguntas_pendientes', 'numero_pregunta', 'respuesta'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Progreso $progreso)
    {

        $this->validate($request, [
            'alternativa_id' => 'required',
            'pregunta_id' => 'required'
        ]);

        if ($request->has('finalizar_evaluacion')) {
            $progreso->update($request->all());
            return redirect(route('evaluaciones.progreso.index'));
        }

        $preguntas_pendientes = collect(json_decode($progreso->preguntas_pendientes));
        $pregunta = Pregunta::findOrFail($preguntas_pendientes->get($request->get('pregunta_id')));
        $data = $request->all();
        $data['pregunta_id'] = $pregunta->id;

        $progreso->respuestas()->where('pregunta_id', $data['pregunta_id'])->delete();
        $progreso->respuestas()->create($data);

        return redirect(route('evaluaciones.progreso.edit', [$progreso, 'pregunta' => $request->get('pregunta_id') + 1]));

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
