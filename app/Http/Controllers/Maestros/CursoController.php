<?php

namespace App\Http\Controllers\Maestros;

use App\Curso;
use App\Curricula;
use App\Http\Requests;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Session;

class CursoController extends Controller
{
    protected function escuelasConCurriculas()
    {
        $escuelas = user()->escuelas()->orderBy('nombre')->get();
        $escuelas->map(function ($escuela) {
            $escuela->curriculas = Curricula::where('Escuela', $escuela->escuela_id)->get();
            $escuela->curriculas->map(function ($curricula) {
                $curricula->Descripcion = encode($curricula->Descripcion);
                $curricula->seleccionado = false;
                return $curricula;
            });
            return $escuela;
        });

        return $escuelas;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $escuelas = $this->escuelasConCurriculas();

        if ($request->has('escuela')) {
            $view = $request->get('escuela') == 1 ? 'escuela' : 'general';
            return view('app.curso.index.' . $view, compact('escuelas'));
        }
        return view('app.curso.index', compact('escuelas'));
    }

    public function gestionGeneral()
    {
        $escuelas = $this->escuelasConCurriculas();

        return view('app.curso.general.index', compact('escuelas'));
    }

    public function horasReales()
    {
        return view('app.curso.general.horas_reales');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('app.curso.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'Curso' => 'required',
            'Descripcion' => 'required',
            'Activo' => 'required'
        ]);
        $requestData = $request->get('item');

        Curso::create($requestData);

        Session::flash('flash_message', 'Curso added!');

        return redirect('curso');
    }

    /**
     * Display the specified resource.
     *
     * @param  $curso
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function show(Request $request, $curso)
    {

        $curso = Curso::findOrFail($curso);
        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $curso
            ], 200);
        }

        return view('app.curso.show', compact('curso'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  $curso
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, $curso)
    {
        $curso = Curso::findOrFail($curso);
        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $curso
            ], 200);
        }

        return view('app.curso.edit', compact('curso'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int $id
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update($id, Request $request)
    {
        $this->validate($request, [
            'Curso' => 'required',
            'Descripcion' => 'required',
            'Activo' => 'required'
        ]);
        $requestData = $request->get('item');

        $curso = Curso::findOrFail($id);
        $curso->update($requestData);

        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $curso
            ], 200);
        }

        return redirect('curso');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Curso $curso
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy(Curso $curso)
    {
        $curso->delete();

        return response([
            'message' => 'Curso eliminado'
        ], 200);
    }

    /**
     * Remove a group of resources from storage.
     *
     * @param  Request $request
     *
     * @return Response
     */
    public function delete(Request $request)
    {
        Curso::whereIn(Curso::first()->getKeyName(), $request->get('items'))->delete();

        return response([
            'message' => 'Eliminado correctamente'
        ], 200);
    }
}
