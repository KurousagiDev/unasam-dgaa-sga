<?php

namespace App\Http\Controllers\Api\Escuela;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Escuela;
use DB;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AlumnosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $tipo = $request->has('tipo') ? $request->get('tipo') : 0;
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings.semestre');

        if ($tipo == 0) {
            $alumnos = CursoProgramado::where('CursoProgramado.Escuela', $escuela->escuela_id)->where('CursoProgramado.Semestre', $semestre)->joinRendimientos()->joinCursos()
                ->select('CursoProgramado.TrabajadorTeoria', 'Cursoprogramado.Curso as curso', 'Cursoprogramado.Curricula as curricula', 'Curso.Nombre as nombre', 'Curso.Ciclo as ciclo',
                    'CursoProgramado.Seccion AS seccion', 'CursoProgramado.Escuela as escuela', DB::raw("COUNT(DISTINCT Rendimiento.Alumno) AS 'matriculados', '--' AS 'grupo'"))
                ->groupBy('CursoProgramado.TrabajadorTeoria', 'Cursoprogramado.Curricula', 'CursoProgramado.Escuela', 'Cursoprogramado.Curso', 'Curso.Nombre', 'CursoProgramado.Seccion', 'Curso.Ciclo')
                ->get();
        }
        if ($tipo == 1) {
            $alumnos = CursoProgramadoGrupo::where('CursoProgramadoGrupo.Escuela', $escuela->escuela_id)->where('CursoProgramadoGrupo.Semestre', $semestre)->joinRendimientos()->joinCursos()
                ->select('CursoProgramadoGrupo.Trabajador', 'CursoProgramadoGrupo.Curso as curso', 'CursoProgramadoGrupo.Curricula as curricula', 'Curso.Nombre as nombre', 'Curso.Ciclo as ciclo',
                    'CursoProgramadoGrupo.Seccion as seccion', 'CursoProgramadoGrupo.Escuela as escuela', 'CursoProgramadoGrupo.Grupo as grupo', DB::raw("COUNT(DISTINCT Rendimiento.Alumno) AS 'matriculados'"))
                ->groupBy('CursoProgramadoGrupo.Trabajador', 'CursoProgramadoGrupo.Escuela', 'CursoProgramadoGrupo.Curricula', 'CursoProgramadoGrupo.Curso', 'Curso.Ciclo', 'Curso.Nombre', 'CursoProgramadoGrupo.Seccion', 'CursoProgramadoGrupo.Grupo')
                ->get();
        }


        return response([
            'alumnos' => $alumnos
        ], 200);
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
    public function destroy($id)
    {
        //
    }
}
