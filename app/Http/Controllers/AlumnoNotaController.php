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

        $cursos_programados = Rendimiento::cursosProgramados($alumno, $semestre)->pluck('CursoProgramado');

        $cursos = CursoProgramado::whereIn('CursoProgramado', $cursos_programados)->get();

        $cursos->map(function ($curso) use ($alumno) {
            $formulas = Formula::where('curso_programado_id', $curso->CursoProgramado)->lists('id');
            $notas_bd = Nota::whereIn('formula_id', $formulas)->where('alumno', $alumno->getId())->get();

            $variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', 0)->get();
            $variables->map(function ($variable) {
                $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get();
                $variable->valor = 22;
                return $variable;
            });
            $rendimiento = Rendimiento::where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
                ->where('Curso', $curso->Curso)->where('Seccion', $curso->Seccion)->where('TipoAprobado', 'M')->where('Semestre', $curso->Semestre)
                ->first();
            $curso->puede_ver_nota = $rendimiento?$rendimiento->Encuesta:false;
            $variables = $this->getNotas($alumno, $variables, $notas_bd)[0]['variables'];
            $peso = 0;
            $suma = 0;

            foreach ($variables as $key => $variable) {
                if ($variable['tipo'] == 0) {
                    $peso = 0;
                    $suma = 0;
                    foreach ($variable['detalles'] as $detalle) {
                        if ($detalle->valor <= 20) {
                            $peso = $peso + $detalle->peso;
                            $suma = $suma + $detalle->peso * $detalle->valor;
                        } else {
                            $peso = $peso + $detalle->peso;
                            $suma = $suma + $detalle->peso * 0;
                        }
                    }
                    $variable['valor'] = ($peso != 0) ? $suma / $peso : 21;
                }
                if ($variable['variable_id'] == 0) {

                    if ($variable['valor'] <= 20) {
                        $peso = $peso + $variable['peso'];
                        $suma = $suma + $variable['peso'] * $variable['valor'];
                    } else {
                        $peso = $peso + $variable['peso'];
                        $suma = $suma + $variable['peso'] * 0;
                    }
                }
            }


            $curso->promedio = ($peso != 0) ? ($suma / $peso) : 'No calculable';

            $curso->variables = $variables;
            $curso->sustitutorio = Aplazado::where('alumno', $alumno->id)->where('curso_programado_id', $curso->CursoProgramado)->first();
            return $curso;
        });

        $formulas = Formula::whereIn('curso_programado_id', $cursos_programados)->where('tipo', '1')->get();
        $notas = Nota::whereIn('formula_id', $formulas->pluck('id'))->where('alumno', $alumno->id)->get();

        $formulas->map(function ($formula) use ($notas, $alumno) {
            $nota_bd = $notas->whereLoose('alumno', $alumno->id)->whereLoose('formula_id', $formula->id)->first();
            $formula->valor = $nota_bd ? $nota_bd->valor : 21;
            $formula->nota = $formula->valor * $formula->peso;
        });

        //return view('pages.alumno.notas.show', compact('notas', 'semestre', 'alumno', 'cursos', 'formulas'));
        return PDF::loadView('pages.alumno.notas.show', compact('notas', 'semestre', 'alumno', 'cursos', 'formulas'))
            ->setPaper('a4')
            //->setOrientation('landscape')
            ->stream('Boleta de notas - ' . $alumno->id . '.pdf');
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

    private function getNotas($alumno, $variables, $notas_bd, $curso = '')
    {
        $notas = [];
        $nota = [];
        $nota['alumno'] = $alumno->id;
        $nota['nombre_alumno'] = $alumno->NombreCompleto;
        $nota['variables'] = [];
        if ($curso) {
            $aplazado = Aplazado::where('alumno', $alumno->id)->where('curso_programado_id', $curso->CursoProgramado)->first();
            $nota['sustitutorio'] = $aplazado ? $aplazado->sustitutorio : '--';
            $nota['nota_id'] = $aplazado ? $aplazado->nota_id : '0';
            $nota['variable_sustituida'] = $aplazado ? $aplazado->variable : '--';
            $nota['aplazado'] = $aplazado ? $aplazado->aplazado : '--';
        }

        foreach ($variables as $key2 => $variable) {
            array_push($nota['variables'], $variable);
        }

        array_push($notas, $nota);


        foreach ($notas as $key => $nota) {
            foreach ($nota['variables'] as $key2 => $variable) {
                if ($variable['tipo'] == 1) {
                    $nota_bd = $notas_bd->whereLoose('formula_id', $variable['id'])->whereLoose('alumno', $nota['alumno'])->first();
                    $notas[$key]['variables'][$key2]['valor'] = $nota_bd ? $nota_bd->valor : 21;
                    $notas[$key]['variables'][$key2]['nota_id'] = $nota_bd ? $nota_bd->id : 0;
                    $notas[$key]['variables'][$key2]['modificable'] = $nota_bd ? $nota_bd->modificable : 0;
                } else {
                    foreach ($variable['detalles'] as $key3 => $detalle) {
                        $nota_bd = $notas_bd->whereLoose('formula_id', $detalle['id'])->whereLoose('alumno', $nota['alumno'])->first();
                        $notas[$key]['variables'][$key2]['detalles'][$key3]['valor'] = $nota_bd ? $nota_bd->valor : 21;
                        $notas[$key]['variables'][$key2]['detalles'][$key3]['nota_id'] = $nota_bd ? $nota_bd->id : 21;
                        $notas[$key]['variables'][$key2]['detalles'][$key3]['modificable'] = $nota_bd ? $nota_bd->modificable : 0;
                        $nota_bd = 0;
                    }
                }
            }
        }
        return $notas;
    }

}
