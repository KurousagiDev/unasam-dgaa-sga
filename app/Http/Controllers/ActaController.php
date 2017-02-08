<?php

namespace App\Http\Controllers;

use App\Acta;
use App;
use PDF;
use App\Alumno;
use App\Aplazado;
use App\Configuracion;
use App\Curso;
use App\CursoProgramado;
use App\Escuela;
use App\Formula;
use App\Nota;
use App\Rendimiento;
use App\Semestre;
use App\Trabajador;
use DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;

class ActaController extends Controller
{

    /**
     * Create a new controller instance.
     *
     */

    public function __construct()
    {
        if (guard() == 'admin') {
            $this->middleware('auth:admin');
        } else {
            $this->middleware('auth:docente', ['except' => ['index', 'create', 'store', 'destroy']]);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $cursos_programados = CursoProgramado::programados($semestre)->get();
        // $cursos_en_actas = Acta::where('semestre', $semestre)->select('curso_programado_id')->get();
        $cursos_programados = $cursos_programados->load('acta');
        return response([
            'cursos' => $cursos_programados
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();
        return view('app.actas.create', compact('semestres'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $cursos = CursoProgramado::where('Semestre', config('settings')->semestre)
            ->select('CursoProgramado as curso_programado_id', 'Semestre as semestre')
            ->distinct('CursoProgramado')->get()->toArray();
        Configuracion::activo()->update(['actas' => 1]);
        Acta::insert($cursos);

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return response([], 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $curso
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit($curso)
    {
        $curso_programado = CursoProgramado::find($curso);

        $formulas = Formula::where('curso_programado_id', $curso)->lists('id');
        Nota::whereIn('formula_id', $formulas)->where('valor', 21)->update([
            'valor' => '00'
        ]);
        $notas_bd = Nota::whereIn('formula_id', $formulas)->get();
        $alumnos = Nota::whereIn('formula_id', $formulas)->select('alumno')->distinct()->lists('alumno');
        $alumnos = Alumno::whereIn('Alumno', $alumnos)->orderBy('NombreCompleto')->get();
        $escuela = Escuela::find($curso_programado->Escuela);
        $variables = Formula::where('curso_programado_id', $curso)->where('variable_id', 0)->get();
        $variables->map(function ($variable) {
            $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get()->toArray();
        });

        $notas = $this->getNotas($alumnos, $variables, $notas_bd, $curso_programado);
        $notas = array_chunk($notas, 25);
        $notas = json_encode($notas);


        $curso = Curso::where([
            'Escuela' => $curso_programado->Escuela,
            'Curso' => $curso_programado->Curso,
            'Curricula' => $curso_programado->Curricula
        ])->firstOrFail();
        $trabajador = Trabajador::where('Trabajador', $curso_programado->Trabajador)->first();

        return view('app.actas.edit', compact('notas', 'curso', 'escuela', 'curso_programado', 'variables', 'trabajador'));

        $pdf = App::make('snappy.pdf.wrapper');
        $pdf->setOption('enable-javascript', true);
        $pdf->setOption('javascript-delay', 2000);
        $pdf->setOption('no-stop-slow-scripts', true);

        $pdf->loadView('pages.nota.show2', compact('notas', 'curso', 'escuela', 'curso_programado', 'variables', 'trabajador'))
            ->setPaper('a4')->setOrientation('landscape');
        $filename = 'Notas - ' . $curso->Nombre . '.pdf';

        return $pdf->stream($filename);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param $curso
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function update(Request $request, $curso)
    {
        $curso_programado = CursoProgramado::find($curso);
        $formulas = Formula::where('curso_programado_id', $curso)->lists('id');
        $notas_bd = Nota::whereIn('formula_id', $formulas)->get();
        $alumnos = Nota::whereIn('formula_id', $formulas)->select('alumno')->distinct()->lists('alumno');
        $alumnos = Alumno::whereIn('Alumno', $alumnos)->orderBy('NombreCompleto')->get();
        $escuela = Escuela::find($curso_programado->Escuela);
        $variables = Formula::where('curso_programado_id', $curso)->where('variable_id', 0)->get();
        $variables->map(function ($variable) {
            $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get()->toArray();
        });

        $notas = $this->getNotas($alumnos, $variables, $notas_bd, $curso_programado);
        $notas = array_chunk($notas, 25);
        $notas = json_encode($notas);


        $curso = Curso::where([
            'Escuela' => $curso_programado->Escuela,
            'Curso' => $curso_programado->Curso,
            'Curricula' => $curso_programado->Curricula
        ])->firstOrFail();
        $trabajador = Trabajador::where('Trabajador', $curso_programado->Trabajador)->first();

        $pdf = App::make('snappy.pdf.wrapper');
        $pdf->setOption('enable-javascript', true);
        $pdf->setOption('javascript-delay', 2000);
        $pdf->setOption('no-stop-slow-scripts', true);

        $pdf->loadView('pages.nota.show2', compact('notas', 'curso', 'escuela', 'curso_programado', 'variables', 'trabajador'))->setPaper('a4')->setOrientation('landscape');
        $filename = 'Notas - ' . $curso->Nombre . '.pdf';
        $pdf->save('res/actas/' . $curso_programado . '-' . $curso_programado->acta->codigo . '.pdf', true);
        return response(['Correcto'], 200);

        dd('AA');
        $curso = CursoProgramado::findOrFail($curso);
        $rendimientos = $curso->rendimientos()->where('CursoProgramado.CursoProgramado', $curso->CursoProgramado)->pluck('Rendimiento');
        $rendimientos = Rendimiento::whereIn('Rendimiento', $rendimientos)->get();

        if ($curso->acta) {
            if ($curso->acta->aprobado) {
                return response(['No puede modificar esta acta'], 403);
            }
            if ($curso->acta->imprimir) {
                return response(['Acta impresa'], 403);
            }
        }
        $this->generarPreActaPdf($curso->CursoProgramado);

        $codigo = $curso->Semestre . '-' . sprintf('%09d', $curso->CursoProgramado) . '-' . Carbon::now()->timestamp;

        $curso->acta()->update([
            'aprobado' => '1',
            'correcto' => '1',
            'usuario_aprueba' => user()->getId(),
            'codigo' => $codigo
        ]);

        $curso->acta->detalles()->delete();
        foreach ($request->get('alumnos') as $alumno) {
            $alumno['aplazado'] = isset($alumno['aplazado']) ? ($alumno['aplazado'] == '' ? 21 : $alumno['aplazado']) : 21;
            $alumno['promedio_sustituido'] = $alumno['promedio_sustituido'] == '' ? 21 : $alumno['promedio_sustituido'];
            $curso->acta->detalles()->create($alumno);
        }

        foreach ($curso->acta->detalles as $nota) {
            $rendimiento = $rendimientos->whereLoose('Alumno', $nota->alumno)->first();

            $rendimiento->update([
                'Promedio' => $nota->promedio_calculado_final,
                'PromedioAntes' => $nota->aplazado > 20 || $nota->aplazado < 0 ? $nota->promedio_calculado_final : $nota->promedio_final,
                'Aplazado' => $nota->aplazado > 20 || $nota->aplazado < 0 ? 'NP' : $nota->aplazado,
                'EsAplazado' => $nota->aplazado > 20 || $nota->aplazado < 0 ? '0' : '1'
            ]);

        }
        // return redirect(route('nota.show', [$curso, 'save' => 1]));
        return response(['message' => 'Finalizado', 200]);
    }

    public function generarPreActaPdf($curso)
    {
        $curso_programado = CursoProgramado::find($curso);
        $formulas = Formula::where('curso_programado_id', $curso)->lists('id');
        $notas_bd = Nota::whereIn('formula_id', $formulas)->get();
        $alumnos = Nota::whereIn('formula_id', $formulas)->select('alumno')->distinct()->lists('alumno');
        $alumnos = Alumno::whereIn('Alumno', $alumnos)->orderBy('NombreCompleto')->get();
        $escuela = Escuela::find($curso_programado->Escuela);
        $variables = Formula::where('curso_programado_id', $curso)->where('variable_id', 0)->get();
        $variables->map(function ($variable) {
            $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get()->toArray();
        });

        $notas = $this->getNotas($alumnos, $variables, $notas_bd, $curso_programado);
        $notas = array_chunk($notas, 25);
        $notas = json_encode($notas);


        $curso = Curso::where([
            'Escuela' => $curso_programado->Escuela,
            'Curso' => $curso_programado->Curso,
            'Curricula' => $curso_programado->Curricula
        ])->firstOrFail();
        $trabajador = Trabajador::where('Trabajador', $curso_programado->Trabajador)->first();

        $pdf = App::make('snappy.pdf.wrapper');
        $pdf->setOption('enable-javascript', true);
        $pdf->setOption('javascript-delay', 2000);
        $pdf->setOption('no-stop-slow-scripts', true);

        $pdf->loadView('pages.nota.show2', compact('notas', 'curso', 'escuela', 'curso_programado', 'variables', 'trabajador'))->setPaper('a4')->setOrientation('landscape');
        $filename = 'Notas - ' . $curso->Nombre . '.pdf';
        $pdf->save('res/actas/' . $curso_programado . '-' . $curso_programado->acta->codigo . '.pdf', true);
        return response(['Correcto'], 200);

    }

    public function getNotas($alumnos, $variables, $notas_bd, $curso = '')
    {
        $notas = [];

        foreach ($alumnos as $key => $alumno) {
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
                array_push($nota['variables'], $variable->toArray());
            }

            array_push($notas, $nota);
        }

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


    /*
     * Correcciones
     */

    public function corregir(Request $request, $curso)
    {


        $curso = CursoProgramado::findOrFail($curso);
        $rendimientos = $curso->rendimientos()->where('CursoProgramado.CursoProgramado', $curso->CursoProgramado)->pluck('Rendimiento');
        $rendimientos = Rendimiento::whereIn('Rendimiento', $rendimientos)->get();
        /*if ($curso->acta) {
            if ($curso->acta->imprimir) {
                return response(['No puede modificar esta acta'], 403);
            }
        }*/

        $codigo = $curso->Semestre . '-' . sprintf('%09d', $curso->CursoProgramado) . '-' . Carbon::now()->timestamp;
        $curso->acta()->update([
            'correcto' => '1',
            //'codigo' => $codigo,
            //'usuario_aprueba' => 'OGEUNASAM'
        ]);
        $curso->acta->detalles()->delete();
        foreach ($request->get('notas') as $grupo) {
            foreach ($grupo as $alumno) {
                $alumno['aplazado'] = isset($alumno['aplazado']) ? ($alumno['aplazado'] == '' ? 21 : $alumno['aplazado']) : 21;
//                $alumno['promedio_sustituido'] = $alumno['promedio_final'] == '' ? 21 : $alumno['promedio_final'];
                $alumno['promedio_calculado_final'] = $alumno['p_final'];
                $curso->acta->detalles()->create($alumno);
            }
        }

        foreach ($curso->acta->detalles as $nota) {
            $rendimiento = $rendimientos->whereLoose('Alumno', $nota->alumno)->first();

            $rendimiento->update([
                'Promedio' => $nota->promedio_calculado_final,
                'PromedioAntes' => $nota->promedio_final,
                'Aplazado' => $nota->aplazado > 20 ? 'NP' : sprintf('%02d', $nota->aplazado),
                'EsAplazado' => $nota->aplazado > 20 ? '0' : '1',
                //'ES' => $nota->sustitutorio > 20 ? '0' : '1',
                'Observaciones' => 'Transferido 18-08-2016 desde MySQl'
            ]);
        }
        //return redirect(route('nota.show', [$curso, 'save' => 1]));
        $siguiente = Acta::where('aprobado', 1)->where('correcto', 5)->first();
        return response([
            'message' => 'Finalizado', 'redirect' => $siguiente->curso_programado_id, 'correcto' => $request->get('correcto')
        ], 200);
    }
}
