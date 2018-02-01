<?php

namespace App\Http\Controllers\Web\Supervision;

use App\Models\Supervision\Categoria;
use App\Models\Supervision\Pregunta;
use App\Models\Supervision\S07;
use Illuminate\Http\Request;
use PDF;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class S07Controller extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $supervisiones = S07::where('user_id', user()->getId())->where('user_type', get_class(user()))->get();

        return view('supervisiones.s07.index', compact('supervisiones'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $preguntas = Pregunta::where('formato_id', 1)->select('categoria_id')->distinct('categoria_id')->pluck('categoria_id');
        $categorias = Categoria::whereIn('id', $preguntas->toArray())->with('preguntas', 'preguntas.alternativas')->get();

        return view('supervisiones.s07.create', compact('categorias'));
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

        $s07 = S07::create($data);

        foreach ($request->get('respuestas') as $respuesta) {
            $s07->respuestas()->create($respuesta);
        }

        return redirect(route('supervision.s07.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(S07 $s07)
    {
        $preguntas = Pregunta::where('formato_id', 1)->select('categoria_id')->distinct('categoria_id')->pluck('categoria_id');
        $categorias = Categoria::whereIn('id', $preguntas->toArray())->with('preguntas', 'preguntas.alternativas')->get();

        $respuestas = $s07->respuestas;

        if(!request()->has('pdf')) {
            return PDF::loadView('supervisiones.s07.print', compact('categorias', 's07', 'respuestas'))->stream('S07.pdf');
        }

        return view('supervisiones.s07.show', compact('categorias', 's07', 'respuestas'));


    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(S07 $s07)
    {
        $preguntas = Pregunta::where('formato_id', 1)->select('categoria_id')->distinct('categoria_id')->pluck('categoria_id');
        $categorias = Categoria::whereIn('id', $preguntas->toArray())->with('preguntas', 'preguntas.alternativas')->get();

        $respuestas = $s07->respuestas;
        return view('supervisiones.s07.edit', compact('categorias', 's07', 'respuestas'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, S07 $s07)
    {
        $data = $request->all();
        $data['user_id'] = user()->getId();
        $data['user_type'] = get_class(user());
        $data['asignaturas_programadas'] = 1400;
        $data['semestre'] = config('settings.semestre');

        $s07->respuestas()->delete();
        $s07->delete();

        $s07 = S07::create($data);

        foreach ($request->get('respuestas') as $respuesta) {
            $s07->respuestas()->create($respuesta);
        }

        return redirect(route('supervision.s07.show', $s07));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(S07 $s07)
    {
        $s07->respuestas()->delete();
        $s07->delete();
        return redirect(route('supervision.s07.index'));

    }
}
