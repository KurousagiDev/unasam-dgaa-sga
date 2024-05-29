<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Curso;
use App\CursoProgramado;
use App\Escuela;
use App\Models\Maestros\Semestre;
use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CursosVirtualesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
     * @param \Illuminate\Http\Request $request
     * @return void
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(Escuela $escuela, Request $request)
    {
        $this->authorizeForUser(user(), 'marcar_cursos_virtuales', $escuela);

        $curso = Curso::where('id', $request->get('curso_id'))->update([
            'virtual' => $request->get('virtual'),
            'prediccion_matriculados' => $request->get('prediccion_matriculados')
        ]);

        // $curso->virtual = true;
        //  $curso->formato_virtual = decode($request->get('formato'));
        //  $curso->save();

        return compact('curso');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function show(Escuela $escuela, $curricula)
    {
        $this->authorizeForUser(user(), 'ver_cursos_virtuales', $escuela);

        $semestre = $this->inicializarSemestreAdelantado();

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_cursos ?,?,?', [$semestre, $escuela->id, $curricula]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $validado = !$escuela->validaciones_curso_semestre()->where('semestre_id', $semestre)->get()->isEmpty();
        
        return compact('cursos', 'semestre', 'validado');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Escuela $escuela, $curso, Request $request)
    {
        $this->authorizeForUser(user(), 'manage', $escuela);
        $curso = Curso::where('id', $curso)->update([
            'virtual' => 0
        ]);
    }
}
