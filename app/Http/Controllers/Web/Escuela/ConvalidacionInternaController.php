<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Alumno;
use App\Escuela;
use App\Rendimiento;
use Carbon\Carbon;
use DB;
use App\Traits\AsignaVariables;
use App\Http\Requests\EscuelaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ConvalidacionInternaController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        return view('app.escuela.convalidacion.interna.index', compact('escuela'));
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
    public function store(Escuela $escuela, Request $request)
    {
        $curso_nuevo = $request->get('curso_nuevo');
        $escuela_curso_nuevo = substr($curso_nuevo,0,2);
        $curricula_curso_nuevo = substr($curso_nuevo,2,2);
        $curso_nuevo = substr($curso_nuevo,4,6);

        DB::connection('sqlsrv')->insert("spIT_CAConvalidacionInternaGrabar ?,?,?,?,?,?,?,?,?,?",
            [$request->get('alumno'), $request->get('sede'), $escuela_curso_nuevo, $curricula_curso_nuevo,
                $curso_nuevo, $request->get('resolucion'), $request->get('resolucion_interna'),$request->get('fecha'),
                $request->get('curso_anterior'),'A']);
    }

    /**
     * Display the specified resource.
     *
     * @param Escuela $escuela
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Escuela $escuela, $alumno)
    {
        $alumno = Alumno::select('alumno as codigo', 'Escuela', 'Nombrecompleto as nombres', 'Curricula as curricula', 'Sede as sede')
            ->with('escuela')->findOrFail($alumno);

        if (user()->cannot('manage', [$alumno, guard()])) {
            return response([
                'msg' => 'No autorizado a ver este alumno'
            ], 403);
        }

        $alumno->nombres = utf8_encode($alumno->nombres);


        $alumno->cursos_convalidados = collect(DB::connection('sqlsrv')->select('kw_escuela_convalidacion_interna_cursos_listar ?,?,?', [$alumno->codigo, $alumno->Escuela, 'TI']));

        $alumno->cursos_nuevos = collect(DB::connection('sqlsrv')->select('kw_escuela_convalidacion_interna_cursos_faltantes ?,?,?,?,?,?,?', array($alumno->codigo, $alumno->Escuela, $alumno->curricula, '', 'E', 'A', 'P')));
        $alumno->cursos_anteriores = collect(DB::connection('sqlsrv')->select('kw_escuela_convalidacion_interna_cursos_anteriores ?,?', array($alumno->codigo, $alumno->Escuela)));


        $alumno->cursos_nuevos->map(function ($curso) {
            return $curso->nombre = utf8_encode($curso->nombre);
        });
        $alumno->cursos_anteriores->map(function ($curso) {
            return $curso->nombre = utf8_encode($curso->nombre);
        });
        $alumno->cursos_convalidados->map(function ($curso) {
            return $curso->nombre = utf8_encode($curso->nombre);
        });

        $alumno->curso_nuevo = $alumno->cursos_nuevos->first() ? $alumno->cursos_nuevos->first()->cursito : '';
        $alumno->curso_anterior = $alumno->cursos_anteriores->first() ? $alumno->cursos_anteriores->first()->rendimiento : '';

        $alumno->resolucion_interna = $alumno->cursos_convalidados->first() ? $alumno->cursos_convalidados->first()->resolucioninterna : '';
        $alumno->resolucion = $alumno->cursos_convalidados->first() ? $alumno->cursos_convalidados->first()->resolucion : '';
        $alumno->fecha = $alumno->cursos_convalidados->first() ? Carbon::parse($alumno->cursos_convalidados->first()->fecha)->format('Y-m-d') : Carbon::now()->format('Y-m-d');

        return response([
            'alumno' => $alumno
        ], 200);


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
    public function destroy(Escuela $escuela, $rendimiento)
    {
        /*
         * TODO
         *
         * Insertar el rendimiento eliminado en la table rendimiento eliminados
         */
        if(guard() == 'alumno'){
            abort(403);
        }

        $rendimiento = Rendimiento::findOrFail($rendimiento);
        $rendimiento->delete();
    }
}
