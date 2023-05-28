<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Curso;
use App\Models\Sga\CursoSemestre;
use App\Traits\AsignaVariables;
use DB;
use App\Escuela;

use App\Http\Requests\EscuelaRequest as Request;
use App\Http\Controllers\Controller;

class CursoSemestreController extends Controller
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

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_curso_semestre_index ?,?', [
            $escuela->escuela_id, $semestre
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

    public function validar(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $this->authorizeForUser(user(), 'solicitar_curso_semestre', [$escuela, $semestre]);


        $escuela->validaciones_curso_semestre()->where('semestre_id', $semestre)->delete();
        $escuela->validaciones_curso_semestre()->create([
            'escuela_id' => $escuela->id,
            'semestre_id' => $semestre,
            'usuario_type' => get_class(user()),
            'usuario_id' => user()->getId()

        ]);

        $validado = !$escuela->validaciones_curso_semestre()->where('semestre_id', $semestre)->get()->isEmpty();

        return compact('validado');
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

        $this->authorizeForUser(user(), 'solicitar_curso_semestre', [$escuela, $request->get('semestre')]);

        $curso = Curso::where('id', $request->get('id'))->firstOrFail();
        if ($escuela->escuela_id != $curso->Escuela) {
            $mensaje = 'No puede manejar los cursos de otra escuela';
            return compact('mensaje');
        }

        $ofertas = $curso->curso_semestre()->where('semestre_id', $request->get('semestre'))->where('curso_id', $request->get('id'))->count();

        if ($ofertas > 0) {
            return response([
                'mensaje' => 'Ya esta ofertado'
            ], 403);
        }

        CursoSemestre::create([
            'curso_id' => $request->get('id'),
            'semestre_id' => $request->get('semestre'),
            'solicitante_type' => get_class(user()),
            'solicitante_id' => user()->getId()
        ]);

        $oferta = $curso->curso_semestre()->select('id', 'curso_id', 'semestre_id', 'solicitante_type', 'solicitante_id')->where('semestre_id', $request->get('semestre'))->first();


        return compact('oferta');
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
    public function destroy(Escuela $escuela, $curso, Request $request)
    {
        $curso = CursoSemestre::findOrFail($curso);

        $this->authorizeForUser(user(), 'solicitar_curso_semestre', [$escuela, $curso->semestre_id]);

        if ($escuela->escuela_id != $curso->curso->Escuela) {
            $mensaje = 'No puede manejar los cursos de otra escuela';
            return compact('mensaje');
        }

        CursoSemestre::where('curso_id', $curso->curso_id)->where('semestre_id', $curso->semestre_id)->update(['deleted_by' => user()->getId()]);
        CursoSemestre::where('curso_id', $curso->curso_id)->where('semestre_id', $curso->semestre_id)->delete();
        $solicitado = false;

        return compact('solicitado');
    }
}
