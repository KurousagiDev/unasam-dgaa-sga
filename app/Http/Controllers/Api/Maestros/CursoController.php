<?php

namespace App\Http\Controllers\Api\Maestros;

use App\Curso;
use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Session;

class CursoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $cursos = Curso::where('Escuela', $request->get('escuela'))->where('Curricula', $request->get('curricula'))->get();
        $cursos = $cursos->load('ciclo', 'escuela');
        $cursos->map(function ($curso) {
            $curso->Nombre = $curso->Nombre;
            $curso->Mascara = utf8_encode($curso->Mascara);
            $curso->nombre_equipo_especializado = utf8_encode($curso->nombre_equipo_especializado);

            return $curso;
        });

        if ($request->has('criterio')) {
            $criterio = $request->get('criterio');
            $cursos = CursoProgramado::programados()->where('Curso.Nombre', 'LIKE', '%' . $criterio . '%')
                ->orWhere('Curso.Curso', 'LIKE', '%' . $criterio . '%')->orderBy('Semestre', 'Desc')->get();
        }


        return response([
            'cursos' => $cursos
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

        $curso = Curso::select('Escuela', 'Curricula', 'Curso', 'Nombre', 'NumeroCreditos', 'HorasTeoria', 'HorasPractica', 'Ciclo', 'TipoCurso')
            ->where('Curso', $curso)->where('Escuela', $request->get('escuela'))->where('Curricula', $request->get('curricula'))
            ->first();

        $curso->Nombre = utf8_encode($curso->Nombre);
        $curso->seccion = CursoProgramado::where('Semestre', $request->get('semestre'))->where('Curso', $curso->Curso)
            ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)->where('Seccion', $request->get('seccion'))
            ->first();
        $curso->seleccion_horas = 'T';
        if ($curso->seccion->TrabajadorTeoria) {
            $curso->seccion->horario = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetNuevo ?,?",
                [$curso->seccion->TrabajadorTeoria, $curso->seccion->Semestre]);
        }


        $curso->seccion->grupos = CursoProgramadoGrupo::where('Semestre', $request->get('semestre'))->where('Curso', $curso->Curso)
            ->where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
            ->where('Seccion', $request->get('seccion'))->get();

        $curso->seccion->grupos->map(function ($grupo) {
            if ($grupo->Trabajador) {
                return $grupo->horario = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetNuevo ?,?",
                    [$grupo->Trabajador, $grupo->Semestre]);
            }
        });

        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $curso
            ], 200);
        }

        return view('app.lugar.show', compact('lugar'));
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
            'Curso' => 'required',
            'Descripcion' => 'required',
            'Activo' => 'required'
        ]);
        $requestData = $request->get('item');

        $lugar = Curso::findOrFail($id);
        $lugar->update($requestData);

        if ($request->wantsJson() || $request->ajax()) {
            return response([
                'message' => 'Recibido correctamente',
                'item' => $lugar
            ], 200);
        }

        return redirect('lugar');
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
