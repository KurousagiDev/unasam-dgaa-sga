<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\CursoProgramado;
use App\Escuela;
use App\Formula;
use App\Nota;
use App;
use App\Rendimiento;
use Illuminate\Http\Request;

use App\Http\Requests;

class NotaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cursos = user()->cursoprogramado(config('settings')->semestre)->get();
        $semestres = user()->cursoprogramado()->select('Semestre')->orderBy('Semestre', 'desc')->distinct()->get()->lists('Semestre');
        $cursos->map(function ($curso, $key) {
            return [
                $curso->escuela_id = $curso->Escuela,
                $curso->nombre_docente = utf8_encode($curso->Nombredocente),
                $curso->nombre_escuela = $curso->escuela->nombre,
                $curso->nombre_curso = $curso->datoscurso->Nombre,
                $curso->curricula = $curso->Curricula,
                $curso->curso = trim($curso->Curso),
                $curso->docente = $curso->Trabajador,
                $curso->seccion = $curso->Seccion,
                $curso->curso_programado_id = $curso->CursoProgramado,
                $curso->variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->get(),
                $curso->notas = Nota::with('formula.cursoprogramado')
                    ->whereIn('formula_id', Formula::where('curso_programado_id', $curso->CursoProgramado)
                        ->lists('id'))->get()->chunk($curso->variables->count() > 0 ? $curso->variables->count() : 1)
            ];
        });


        return view('pages.nota.index', compact('cursos', 'semestres'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $curso = CursoProgramado::findOrFail($request->get('curso'));
        $semestre = $request->get('semestre');
        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $semestre,
            'TipoAprobado' => 'M'
        ])->lists('Alumno');

        $alumnos = Alumno::whereIn('Alumno', $alumnos)->get();

        $variables = Formula::where('curso_programado_id', $request->get('curso'))->where('variable_id', 0)->get();
        $variables->map(function ($variable) {
            $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get();
        });


        $notas = collect([]);
        foreach ($alumnos as $alumno) {
            $nota = new Nota;
            $nota->alumno = $alumno->id;
            $nota->nombre_alumno = $alumno->NombreCompleto;
            $nota->variables = collect([]);
            foreach ($variables as $variable) {
                $nota->variables->push($variable);
            }
            $notas->push($nota);
        }

        //  dd(json_encode($notas));
        return view('pages.nota.create', compact('curso', 'semestre', 'variables', 'alumnos', 'notas'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        /*
                $notas = $request->get('notas');
                $curso = $request->get('variables')[0]['curso_programado_id'];

                foreach ($notas as $key => $nota) {

                    $notas[$key] = array_except($nota, ['nombre_alumno']);

                    foreach ($notas[$key]['variables'] as $key2 => $variable) {
                        $notas[$key]['variables'][$key2] = array_except($variable, ['curso_programado_id', 'tipo', 'variable_id', 'descripcion']);
                        foreach ($notas[$key]['variables'][$key2]['detalles'] as $key3 => $detalle) {
                            $notas[$key]['variables'][$key2]['detalles'][$key3] = array_except($detalle, ['curso_programado_id', 'tipo', 'variable_id', 'descripcion']);
                        }
                    }

                    Nota::create([
                        'alumno' => $notas[$key]['alumno'],
                        'valor' => json_encode($notas[$key]['variables']),
                        'curso_programado_id' => $curso
                    ]);
                }

                dd(json_encode($notas));
        */

        foreach ($request->get('notas') as $variables) {
            foreach ($variables['variables'] as $variable) {
                if ($variable['tipo'] == 1) {
                    Nota::create([
                        'alumno' => $variables['alumno'],
                        'formula_id' => $variable['id'],
                        'valor' => $variable['valor']
                    ]);
                }
                foreach ($variable['detalles'] as $nota) {
                    Nota::create([
                        'alumno' => $variables['alumno'],
                        'formula_id' => $nota['id'],
                        'valor' => $nota['valor']
                    ]);
                }
            }
        }

        //return redirect(route('nota.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int $curso
     * @return \Illuminate\Http\Response
     */
    public function show($curso)
    {
        $curso_programado = CursoProgramado::find($curso);

        $formulas = Formula::where('curso_programado_id', $curso)->lists('id');
        $alumnos = Nota::whereIn('formula_id', $formulas)->select('alumno')->distinct()->lists('alumno');
        $alumnos = Alumno::whereIn('Alumno', $alumnos)->get();
        $escuela = Escuela::find($curso_programado->Escuela);
        $variables = Formula::where('curso_programado_id', $curso)->where('variable_id', 0)->get();
        $variables->map(function ($variable) {
            $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get();
        });


        // dd($alumnos);
        $notas = collect([]);
        foreach ($alumnos as $alumno) {
            $nota = new Nota;
            $nota->alumno = $alumno->id;
            $nota->nombre_alumno = $alumno->NombreCompleto;
            $nota->variables = collect([]);
            foreach ($variables as $variable) {
                if ($variable->tipo == '1') {
                    $variable->valor = Nota::where('alumno', $alumno->id)->where('formula_id', $variable->id)->first()->valor;
                    foreach ($variable->detalles as $detalle) {
                        $detalle->valor = Nota::where('alumno', $alumno->id)->where('formula_id', $detalle->id)->first()->valor;
                    }
                }
                $nota->variables->push($variable);
            }

            $notas->push($nota);
        }
        //  dd($formulas);
        $curso = $curso_programado->datoscurso;


        $pdf = App::make('snappy.pdf.wrapper');
        $pdf->setOption('enable-javascript', true);
        $pdf->setOption('javascript-delay', 2000);
        $pdf->setOption('enable-smart-shrinking', true);
        $pdf->setOption('no-stop-slow-scripts', true);



        $pdf->loadView('pages.nota.show', compact('notas', 'curso', 'escuela', 'curso_programado', 'variables'))->setPaper('a4')->setOrientation('landscape');
        $filename = 'Notas.pdf';


        return $pdf->stream($filename);

        // ->loadHTML(view('frontend.food-nutrition.food.pdf', get_defined_vars())


        return view('pages.nota.show', compact('notas', 'curso', 'escuela', 'curso_programado', 'variables'));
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
