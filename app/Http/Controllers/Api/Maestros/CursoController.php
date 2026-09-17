<?php

namespace App\Http\Controllers\Api\Maestros;

use App\Ciclo;
use App\Curso;
use App\CursoProgramado;
use App\Http\Requests;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Session;

class CursoController extends Controller
{
    protected function cursoQueryConLlaveCompuesta(Request $request, $curso)
    {
        return Curso::where('Escuela', $request->get('escuela'))
            ->where('Curricula', $request->get('curricula'))
            ->where('Curso', $curso);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        if ($request->has('criterio')) {
            $criterio = $request->get('criterio');
            $cursos = CursoProgramado::programados()->where('Curso.Nombre', 'LIKE', '%' . $criterio . '%')
                ->orWhere('Curso.Curso', 'LIKE', '%' . $criterio . '%')->orderBy('Semestre', 'Desc')->get();

            return response([
                'cursos' => $cursos
            ], 200);
        }

        $this->validate($request, [
            'escuela' => 'required',
            'curricula' => 'required'
        ]);

        $cursos = Curso::join('Ciclo', 'Ciclo.Ciclo', '=', 'Curso.Ciclo')
            ->where('Curso.Escuela', $request->get('escuela'))
            ->where('Curso.Curricula', $request->get('curricula'))
            ->select(
                'Curso.Escuela',
                'Curso.Curricula',
                'Curso.Curso',
                'Curso.Nombre',
                'Curso.Ciclo',
                'Curso.NumeroCreditos',
                'Curso.HorasTeoria',
                'Curso.HorasPractica',
                'Curso.HorasReales',
                'Ciclo.Valor as ciclo_valor',
                'Ciclo.id as ciclo_id'
            )
            ->orderBy('Ciclo.id')
            ->orderBy('Curso.Curso')
            ->get();

        $cursos->map(function ($curso) {
            $curso->Nombre = $curso->Nombre;
            return $curso;
        });

        return response([
            'cursos' => $cursos,
            'ciclos' => Ciclo::orderBy('id')->get(['Ciclo', 'Valor', 'id'])
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('app.lugar.create');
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

        return redirect('lugar');
    }

    /**
     * Display the specified resource.
     *
     * @param  $lugar
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function show(Request $request, $curso)
    {
        $this->validate($request, [
            'escuela' => 'required',
            'curricula' => 'required'
        ]);

        $curso = $this->cursoQueryConLlaveCompuesta($request, $curso)
            ->select(
                'Escuela',
                'Curricula',
                'Curso',
                'Nombre',
                'Ciclo',
                'NumeroCreditos',
                'HorasTeoria',
                'HorasPractica',
                'HorasReales'
            )
            ->firstOrFail();

        $curso->Nombre = $curso->Nombre;

        return response([
            'message' => 'Recibido correctamente',
            'item' => $curso,
            'ciclos' => Ciclo::orderBy('id')->get(['Ciclo', 'Valor', 'id'])
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  $lugar
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, $lugar)
    {
        $lugar = Curso::findOrFail($lugar);
        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $lugar
            ], 200);
        }

        return view('app.lugar.edit', compact('lugar'));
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
            'escuela' => 'required',
            'curricula' => 'required',
            'item.Nombre' => 'required',
            'item.Ciclo' => 'required',
            'item.NumeroCreditos' => 'required|numeric',
            'item.HorasTeoria' => 'required|numeric',
            'item.HorasPractica' => 'required|numeric',
            'item.HorasReales' => 'required|numeric'
        ]);

        $item = $request->get('item');
        $curso = $this->cursoQueryConLlaveCompuesta($request, $id)->firstOrFail();

        $curso->update([
            'Nombre' => $item['Nombre'],
            'Ciclo' => $item['Ciclo'],
            'NumeroCreditos' => $item['NumeroCreditos'],
            'HorasTeoria' => $item['HorasTeoria'],
            'HorasPractica' => $item['HorasPractica'],
            'HorasReales' => $item['HorasReales']
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Curso actualizado correctamente',
                'item' => $curso
            ], 200);
        }

        return redirect('cursos');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Curso $lugar
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy(Curso $lugar)
    {
        $lugar->delete();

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
