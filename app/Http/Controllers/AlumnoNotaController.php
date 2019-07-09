<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\CursoProgramado;
use App\Formula;
use App\Http\Requests\MatriculaRequest;
use App\Nota;
use App\Rendimiento;
use App\Semestre;
use App\Aplazado;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;

class AlumnoNotaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(MatriculaRequest $request, Alumno $alumno)
    {
        $semestres = $alumno->rendimientosSinCurricula()->where('TipoAprobado', 'M')
            ->select('Semestre', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Grupo')->orderBy('Semestre', 'ASC')
            ->select('Semestre')->distinct()->pluck('Semestre');

        return view('pages.alumno.notas.index', compact('semestres', 'alumno'));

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
    public function show(MatriculaRequest $request, Alumno $alumno, $semestre)
    {
        $semestre = Semestre::findOrFail($semestre);

        $cursos_matriculados = Rendimiento::cursosProgramados($alumno, $semestre)
            ->select('Rendimiento.Alumno', 'CursoProgramado.CursoProgramado', 'CursoProgramado.TrabajadorTeoria', 'Rendimiento.Escuela', 'Rendimiento.Curricula', 'Rendimiento.Curso', 'Rendimiento.Encuesta')
            ->distinct()->get();

        $cursos = $this->obtenFormulas($cursos_matriculados);
        $cursos->load('curso');

        return PDF::loadView('pages.alumno.notas.show', compact('semestre', 'alumno', 'cursos'))
            ->setPaper('a4')
            //->setOrientation('landscape')
            ->stream('Boleta de notas - ' . $alumno->getId() . '.pdf');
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

    private function obtenFormulas($cursos_matriculados)
    {
        foreach ($cursos_matriculados as $curso) {
            $curso->formulas = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', 0)
                ->with(['detalles.notaAlumno' => function ($query) use ($curso) {
                    return $query->where('alumno', $curso->Alumno);
                }, 'notaAlumno' => function ($query) use ($curso) {
                    return $query->where('alumno', $curso->Alumno);
                }])->get();
            if (!$curso->formulas->isEmpty()) {
                foreach ($curso->formulas as $formula) {
                    if (!$formula->detalles->isEmpty()) {
                        foreach ($formula->detalles as $detalle) {
                            $nota = $detalle->notaAlumno ? $detalle->notaAlumno->valor : 0;
                            if ($nota > 20 || $nota < 0) {
                                $nota = 0;
                            }
                            $detalle->valor_total = $nota * $detalle->peso;
                        }
                        $formula->valor_total = $formula->peso * $formula->detalles->sum('valor_total') / $formula->detalles->sum('peso');
                    } else {
                        $nota = $formula->notaAlumno ? $formula->notaAlumno->valor : 0;
                        $formula->valor_total = $nota * $formula->peso;
                    }
                }
                $curso->valor_total = $curso->formulas->sum('valor_total') / $curso->formulas->sum('peso');
            }
            $curso->sustitutorio = Aplazado::where('alumno', $curso->Alumno)->where('curso_programado_id', $curso->CursoProgramado)->first();
        }
        return $cursos_matriculados;
    }

}
