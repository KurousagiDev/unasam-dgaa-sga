<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Alumno;
use DB;
use App\Escuela;
use App\Http\Requests\EscuelaRequest as Request;
use App\Http\Controllers\Controller;
use App\Traits\AsignaVariables;

class ParalelosController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_paralelos_index_listar_alumnos ?,?', [
            $escuela->escuela_id, $semestre
        ]);

        $alumnos = $this->convierteConsultaAObjeto(collect($alumnos));
        $alumnos = $alumnos->whereLoose('puede_llevar_paralelos', true);
        $alumnos->map(function($a) use ($semestre) {
            $a->cursos = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_paralelos_edit_listar_materias ?,?', [
                $a->codigo, $semestre
            ]))->count();
            $a->tiene_paralelos = $a->cursos > 0;
            $a->es_regular = false;
            $promedios = collect(DB::connection('sqlsrv')->select("EXEC sga.kw_alumno_promedio_semestre_anterior_solo_alumno ?,?", [
                $a->codigo, $semestre
            ]))->first();

            if ($promedios->creditosmatriculados == $promedios->creditosaprobados) {
                $a->es_regular = true;
            }
            if ($promedios->creditosaprobados >= 12) {
                $a->es_regular = true;
            }

            return $a;
        });

        if ($request->has('solo_activos')) {

        }
        $alumnos = $alumnos->whereLoose('puede_llevar_paralelos', true)->whereLoose('tiene_paralelos', true)->whereLoose('es_regular', true);
        $escuelas = user()->escuelas;
        return view('app.escuela.paralelos.index', compact('escuela', 'alumnos', 'escuelas'));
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
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
    public function edit(Escuela $escuela, $alumno, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $alumno = Alumno::findOrFail($alumno);
        if ($alumno->Escuela != $escuela->escuela_id) {
            abort(403);
        }

        if(!user()->administrador) {
            abort(403);
        }

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_paralelos_edit_listar_materias ?,?', [
            $alumno->getId(), $semestre
        ]);
        $cursos = $this->convierteConsultaAObjeto(collect($cursos));

        $cursos->map(function ($curso) use ($semestre) {
            $curso->grupos = collect([]);
            $curso->grupos = $this->convierteConsultaAObjeto(DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_create_obtener_grupos ?,?',
                [$curso->curso->id, $semestre]));
            if ($curso->grupos->count() == 0) {
                $curso->llevable = false;
                $curso->motivos = $curso->motivos . '\n No se aperturó este semestre.';
            }
            $curso->motivos = explode('\n', $curso->motivos);
            return $curso;
        });
        return view('app.escuela.paralelos.edit', compact('escuela', 'cursos', 'alumno', 'semestre'));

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
