<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Curso;
use App\Models\RequerimientoMateria;
use App\Traits\AsignaVariables;
use DB;
use App\Escuela;

use App\Http\Requests\EscuelaRequest as Request;
use App\Http\Controllers\Controller;

class RequerimientoMateriaController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $curricula = $escuela->curriculas()->orderBy('Vigente', 'desc')->firstOrFail();
        $curricula = $this->asignarVariable('curricula', $curricula->Curricula, $request);

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_requerimiento_materias_index ?,?,?', [
            $escuela->escuela_id, $curricula, $semestre
        ]));
        $cursos = $this->convierteConsultaAObjeto($cursos);
        // dd($cursos);
        /* $cursos->map(function ($curso) {
             $curso->curso = encode($curso->curso);
             $curso->departamento = encode($curso->departamento);
             $curso->solicitado = $curso->solicitado ? $curso->solicitado == 1 : false;
             return $curso;
         });
 */
        return compact('cursos');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Escuela $escuela
     * @param Request|\Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
           // $mensaje = 'El periodo de solicitudes ha terminado';
           // return response(compact('mensaje'), 403);
        }
        if (user()->id == 97) {
            $mensaje = 'No se pueden hacer cambios';
            return response(compact('mensaje'), 403);
        }

        $curso = Curso::where('id', $request->get('id'))->firstOrFail();
        if ($escuela->escuela_id != $curso->Escuela) {
            $mensaje = 'No puede manejar los cursos de otra escuela';
            return compact('mensaje');
        }

        $requerimientos = $curso->requerimientos_materia()->where('semestre', $request->get('semestre'))->where('curso_id', $request->get('id'))->count();

        if ($requerimientos > 0) {
            return response([
                'mensaje' => 'Ya esta solicitado'
            ], 403);
        }

        RequerimientoMateria::create([
            'curso_id' => $request->get('id'),
            'semestre' => $request->get('semestre'),
            'solicitante_type' => get_class(user()),
            'solicitante_id' => user()->getId(),
            'solicitado' => true
        ]);

        $requerimiento = $curso->requerimientos_materia()->select('id', 'curso_id', 'semestre', 'solicitante_type', 'solicitante_id', 'solicitado')->where('semestre', $request->get('semestre'))->first();

        $solicitado = $requerimiento ? $requerimiento->solicitado == 1 : false;

        return compact('solicitado', 'requerimiento');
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
    public function destroy(Escuela $escuela, $requerimiento, Request $request)
    {
        if (!user()->administrador()) {

           // $mensaje = 'El periodo de solicitudes ha terminado';
          //  return response(compact('mensaje'), 403);

        }

        $requerimiento = RequerimientoMateria::findOrFail($requerimiento);
        if ($escuela->escuela_id != $requerimiento->curso->Escuela) {
            $mensaje = 'No puede manejar los cursos de otra escuela';
            return compact('mensaje');
        }

        $requerimiento->delete();
        $solicitado = false;

        return compact('solicitado');
    }
}
