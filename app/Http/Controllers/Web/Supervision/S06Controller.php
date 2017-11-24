<?php

namespace App\Http\Controllers\Web\Supervision;

use App\Models\Supervision\Categoria;
use App\Models\Supervision\Pregunta;
use App\Models\Supervision\S06;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class S06Controller extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $supervisiones = S06::where('user_id', user()->getId())->where('user_type', get_class(user()))->get();

        return view('supervisiones.s06.index', compact('supervisiones'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $preguntas = Pregunta::where('formato_id', 2)->select('categoria_id')->distinct('categoria_id')->pluck('categoria_id');
        $categorias = Categoria::whereIn('id', $preguntas->toArray())->with('preguntas', 'preguntas.alternativas')->get();

        return view('supervisiones.s06.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $data['user_id'] = user()->getId();
        $data['user_type'] = get_class(user());
        $data['asignaturas_programadas'] = 1400;
        $data['semestre'] = config('settings.semestre');

        $s06 = S06::create($data);

        foreach ($request->get('respuestas') as $respuesta) {
            $s06->respuestas()->create($respuesta);
        }

        return redirect(route('supervision.s06.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(S06 $s06)
    {
        $preguntas = Pregunta::where('formato_id', 2)->select('categoria_id')->distinct('categoria_id')->pluck('categoria_id');
        $categorias = Categoria::whereIn('id', $preguntas->toArray())->with('preguntas', 'preguntas.alternativas')->get();

        $respuestas = $s06->respuestas;
        return view('supervisiones.s06.show', compact('categorias', 's06', 'respuestas'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(S06 $s06)
    {
        $preguntas = Pregunta::where('formato_id', 2)->select('categoria_id')->distinct('categoria_id')->pluck('categoria_id');
        $categorias = Categoria::whereIn('id', $preguntas->toArray())->with('preguntas', 'preguntas.alternativas')->get();

        $respuestas = $s06->respuestas;
        return view('supervisiones.s06.edit', compact('categorias', 's06', 'respuestas'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, S06 $s06)
    {
        $data = $request->all();
        $data['user_id'] = user()->getId();
        $data['user_type'] = get_class(user());
        $data['asignaturas_programadas'] = 1400;
        $data['semestre'] = config('settings.semestre');

        $s06->respuestas()->delete();
        $s06->delete();

        $s06 = S06::create($data);

        foreach ($request->get('respuestas') as $respuesta) {
            $s06->respuestas()->create($respuesta);
        }

        return redirect(route('supervision.s06.show', $s06));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(S06 $s06)
    {
        $s06->respuestas()->delete();
        $s06->delete();
        return redirect(route('supervision.s06.index'));

    }
}
