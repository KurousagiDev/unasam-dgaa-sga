<?php

namespace App\Http\Controllers\Web\EvaluacionCompetencias\Cursos;

use App\Alumno;
use App\CursoProgramado;
use App\Formula;
use App\Http\Controllers\TrabajadorNotaController;
use App\Nota;
use App\Rendimiento;
use App\Trabajador;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class NotasController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador, Request $request)
    {
        return view('evaluacion_competencias.trabajador.cursos.notas', compact('trabajador'));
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
    public function edit(Trabajador $trabajador, $cursoProgramado)
    {
        $formulas = Formula::where('curso_programado_id', $cursoProgramado)->lists('id');
        $notas_bd = Nota::whereIn('formula_id', $formulas)->get();
        $notas_controller = new TrabajadorNotaController();
        $curso = CursoProgramado::find($cursoProgramado);
        if (guard() == 'docente') {
            if ($curso->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }
        if ($curso->acta) {
            if ($curso->acta->imprimir) {
                return response(['No puede modificar esta acta'], 403);
            }
        }

        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso, 'Seccion' => $curso->Seccion, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M'
        ])->lists('Alumno');

        $alumnos = Alumno::whereIn('Alumno', $alumnos)->orderBy('NombreCompleto')->get();

        $variables = Formula::where('curso_programado_id', $cursoProgramado)->where('variable_id', 0)->get();
        $variables->map(function ($variable) {
            $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get()->toArray();
        });

        if ($notas_bd->count() == 0) {
            $notas_bd = $notas_controller->insertNotas($cursoProgramado, $alumnos, $formulas);
        }

        $notas = json_encode($notas_controller->getNotas($alumnos, $variables, $notas_bd));

        return view('evaluacion_competencias.trabajador.cursos.notas.edit', compact('curso', 'semestre', 'variables', 'alumnos', 'notas'));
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
