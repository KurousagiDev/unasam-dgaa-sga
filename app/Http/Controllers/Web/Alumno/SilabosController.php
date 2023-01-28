<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\CursoProgramado;
use App\Formula;
use Illuminate\Http\Request;

use PDF;
use App\Http\Controllers\Controller;
use App\Silabo;

class SilabosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'ver_reportes_generales', $alumno);

        $semestres = $alumno->rendimientosSinCurricula()->where('Rendimiento.TipoAprobado', 'M')
            ->join('Semestre', 'Semestre.Semestre', '=', 'Rendimiento.Semestre')
            ->select('Semestre.orden', 'Rendimiento.Semestre', 'Rendimiento.Escuela', 'Rendimiento.Curricula', 'Rendimiento.Curso', 'Rendimiento.Seccion', 'Rendimiento.Grupo')
            ->orderBy('Semestre.orden', 'desc')->get();

        $semestres->map(function ($curso) {
            $curso->silabo = Silabo::where([
                'escuela_id' => $curso->Escuela,
                'curricula' => $curso->Curricula,
                'curso' => trim($curso->Curso),
                'seccion' => $curso->Seccion,
                'semestre' => $curso->Semestre
            ])->first();

            $curso->CursoProgramado = CursoProgramado::select(
                'CursoProgramado',
                'Sede',
                'Escuela',
                'Curricula',
                'Curso',
                'Seccion',
                'Semestre',
                'Trabajador',
                'TrabajadorTeoria',
                'tipo',
                'Capacidad',
                'modificable',
                'programador_id'
            )->where([
                'Escuela' => $curso->Escuela,
                'Curricula' => $curso->Curricula,
                'Curso' => trim($curso->Curso),
                'Seccion' => $curso->Seccion,
                'Semestre' => $curso->Semestre
            ])->with(['silaboCompetencia' => function ($a) {
                $a->select('id', 'CursoProgramado', 'valido'); //->where('valido','1');
            }])->first();

            $curso->datos_curso = $curso->curso()->select('Curso', 'Nombre')->first();

            if ($curso->datos_curso) {
                $curso->datos_curso->Nombre = utf8_encode($curso->datos_curso->Nombre);
            }


            return $curso;
        });

        $semestres = $semestres->groupBy('Semestre');

        return view('app.alumno.silabo.index', compact('semestres', 'alumno'));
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
    public function show(Alumno $alumno, $curso_programado, Request $request)
    {
        $curso_programado = CursoProgramado::findOrFail($curso_programado);
        $silabo = $curso_programado->silaboCompetencia;
        $rendimiento = $alumno->rendimientos()
            ->where('Semestre', $curso_programado->Semestre)
            ->where('Curso', $curso_programado->Curso)
            ->where('Escuela', $curso_programado->Escuela)
            ->where('Curricula', $curso_programado->Curricula)
            ->where('Seccion', $curso_programado->Seccion)
            ->get();
        if ($rendimiento->count() == 0) {
            abort(403, 'Este sílabo no está asignado al alumno');
        }
        $formulas = $silabo->curso_programado->formulas()->where('variable_id', 0)->get();
        $formulas->map(function ($formula) {
            $formula->detalle = Formula::where('variable_id', $formula->id)->where('tipo', 1)->get();
            return $formula;
        });

        if ($request->has('pdf')) {
            return PDF::loadView('app.alumno.silabo.print', compact('alumno', 'silabo', 'formulas'))
                ->setOption('enable-javascript', true)
                ->setOption('javascript-delay', 2500)
                ->setPaper('A4')
                ->setOption('no-stop-slow-scripts', true)
                ->stream('Silabo - ' . $curso_programado->datoscurso->Nombre . ' - ' . $curso_programado->Semestre . '.pdf');
        }
        return view('app.alumno.silabo.show', compact('alumno', 'silabo', 'formulas'));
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
