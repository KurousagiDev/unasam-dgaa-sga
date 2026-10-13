<?php

namespace App\Http\Controllers;

use App\Formula;
use App\CursoProgramado;
use App\Nota;
use App\Rendimiento;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Acta;

use App\Http\Requests;

/**
 * Legacy: la UI docente/admin de fórmulas fue migrada a TrabajadorFormulaController
 * (rutas trabajador.formula.*). Este controlador se conserva por compatibilidad.
 */
class FormulaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.formula.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $cursos = user()->cursoprogramado(config('settings')->semestre)->select('CursoProgramado','Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria',
            'Nombredocente', 'tipo', 'Capacidad', 'modificable', 'programador_id')->get();
        $semestres = user()->cursoprogramado()->select('Semestre')->orderBy('Semestre', 'desc')->distinct()->get()->lists('Semestre');
        if ($request->ajax() || $request->wantsJson()) {
            $cursos = user()->cursoprogramado($request->get('semestre'))->select('CursoProgramado','Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria',
                'Nombredocente', 'tipo', 'Capacidad', 'modificable', 'programador_id')->get();
            $semestres = user()->cursoprogramado()->select('Semestre')->orderBy('Semestre', 'desc')->distinct()->get()->lists('Semestre');
            $cursos->map(function ($curso, $key) {
                $curso->escuela_id = $curso->Escuela;
                $curso->nombre_docente = encode($curso->Nombredocente);
                $curso->nombre_escuela = $curso->escuela->nombre;
                $curso->datoscurso = $curso->datoscurso()->select('Nombre','Mascara','Escuela','Curricula','Curso','NumeroCreditos','HorasPractica','HorasTeoria','Tipo')->first();

                $curso->nombre_curso = $curso->datoscurso->Nombre;
                $curso->curricula = $curso->Curricula;
                $curso->curso = trim($curso->Curso);
                $curso->datoscurso->Nombre = encode($curso->datoscurso->Nombre);
                $curso->datoscurso->Mascara = encode($curso->datoscurso->Mascara);
                $curso->docente = $curso->Trabajador;
                $curso->nuevo = true;
                $curso->seccion = $curso->Seccion;
                $curso->curso_programado_id = $curso->CursoProgramado;
                $curso->variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', 0)->get();
                $curso->variables->map(function ($variable) {
                    $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get();
                    $variable->visible = 0;
                });
                $curso->nuevo = $curso->variables?false:true;

                return $curso;
            });
            return $cursos;
        }

        $cursos->map(function ($curso, $key) {
            $curso->escuela_id = $curso->Escuela;
            $curso->nombre_docente = encode($curso->Nombredocente);
            $curso->nombre_escuela = $curso->escuela->nombre;
            $curso->datoscurso = $curso->datoscurso()->select('Nombre','Mascara','Escuela','Curricula','Curso','NumeroCreditos','HorasPractica','HorasTeoria','Tipo')->first();

            $curso->nombre_curso = $curso->datoscurso->Nombre;
            $curso->curricula = $curso->Curricula;
            $curso->curso = trim($curso->Curso);
            $curso->datoscurso->Nombre = encode($curso->datoscurso->Nombre);

            $curso->datoscurso->Mascara = encode($curso->datoscurso->Mascara);
            $curso->docente = $curso->Trabajador;
            $curso->seccion = $curso->Seccion;
            $curso->curso_programado_id = $curso->CursoProgramado;
            $curso->variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', 0)->get();
            $curso->variables->map(function ($variable) {
                $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get();
                $variable->visible = 0;
            });
            $curso->nuevo = $curso->variables?false:true;
            return $curso;
        });
        return view('pages.formula.create', compact('cursos', 'semestres'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $tiene_acta = Acta::where('curso_programado_id', $request->get('curso_programado_id'))->where('aprobado', 1)->first();
        if ($tiene_acta) {
            return response(['message' => 'No se puede modificar la fórmula porque ya tiene una acta aprobada'], 403);
        }
        $curso = CursoProgramado::findOrFail($request->get('curso_programado_id'));
        if ($curso->Semestre != config('settings')->semestre) {
      //      return response(['message' => 'No puede modificar esta formula'], 403);
        }
        //return response(['message' => 'El periodo de ingreso de fórmulas ha finalizado'], 403);
        $this->validate($request, [
            'variables.*.peso' => 'required',
            'variables.*.variable' => 'required',
            'variables.*.descripcion' => 'required'
        ]);


        Formula::where('curso_programado_id', $request->get('curso_programado_id'))->delete();

        foreach ($request->get('variables') as $variable) {
            $formula = Formula::create([
                'curso_programado_id' => $request->get('curso_programado_id'),
                'variable' => $variable['variable'],
                'peso' => $variable['peso'],
                'descripcion' => $variable['descripcion'],
                'fecha_programada' => $variable['fecha_programada'],
                'modificable_hasta' => Carbon::createFromFormat('d/m/Y', $variable['fecha_programada'])->addDays(7)->toDateString(),
                'tipo' => !$variable['detalles'] ? 1 : 0,
                'variable_id' => 0
            ]);
            $peso = 0;
            foreach ($variable['detalles'] as $detalle) {
                $peso = $peso + $detalle['peso'];
            }
            foreach ($variable['detalles'] as $detalle) {
                Formula::create([
                    'curso_programado_id' => $request->get('curso_programado_id'),
                    'variable' => $detalle['variable'],
                    'peso' => $detalle['peso'] * $formula->peso / $peso,
                    'descripcion' => $detalle['descripcion'],
                    'fecha_programada' => $detalle['fecha_programada'],
                    'modificable_hasta' => Carbon::createFromFormat('d/m/Y', $detalle['fecha_programada'])->addDays(7)->toDateString(),
                    'tipo' => 1,
                    'variable_id' => $formula->id
                ]);
            }
        }


        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M', 'Seccion' => $curso->Seccion
        ])->lists('Alumno');

        $variables = Formula::where('curso_programado_id', $request->get('curso_programado_id'))->where('tipo', 1)->get();

        $notas = [];
        foreach ($alumnos as $alumno) {
            foreach ($variables as $variable) {
                $nota = [
                    'valor' => '21',
                    'alumno' => $alumno,
                    'created_at' => Carbon::now()->toDateString(),
                    'updated_at' => Carbon::now()->toDateString(),
                    'formula_id' => $variable->id
                ];
                array_push($notas, $nota);
            }
        }

        Nota::insert($notas);
        return response(['message' => 'Formula agregada'], 200);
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
        $tiene_acta = Acta::where('curso_programado_id', $id)->where('aprobado', 1)->first();
        if ($tiene_acta) {
           abort(403, 'No se puede modificar la fórmula porque ya tiene una acta aprobada');
        }
        $curso = CursoProgramado::select('CursoProgramado','Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria',
            'Nombredocente', 'tipo', 'Capacidad', 'modificable', 'programador_id')->findOrFail($id);
        if (guard() == 'docente') {
            if ($curso->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }
        if ($curso->Semestre != config('settings')->semestre) {
      //      return back();
        }
        $curso->escuela_id = $curso->Escuela;
        $curso->datoscurso = $curso->datoscurso()->select('Nombre','Mascara','Escuela','Curricula','Curso','NumeroCreditos','HorasPractica','HorasTeoria','Tipo')->first();

        $curso->nombre_docente = encode($curso->Nombredocente);
        $curso->nombre_escuela = $curso->escuela->nombre;
        $curso->nombre_curso = $curso->datoscurso->Nombre;
        $curso->curricula = $curso->Curricula;
        $curso->curso = trim($curso->Curso);
        $curso->datoscurso->Nombre = encode($curso->datoscurso->Nombre);
        $curso->datoscurso->Mascara = encode($curso->datoscurso->Mascara);

        $curso->docente = $curso->Trabajador;
        $curso->seccion = $curso->Seccion;
        $curso->curso_programado_id = $curso->CursoProgramado;
        $curso->variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', 0)->get();
        $curso->variables->map(function ($variable) {
            $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get();
            $variable->visible = 0;
        });


        return view('pages.formula.edit', compact('curso'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Formula $formula
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Formula $formula)
    {
        $tiene_acta = Acta::where('curso_programado_id', $formula->curso_programado_id)->where('aprobado', 1)->first();
        if ($tiene_acta) {
            return response(['message' => 'No se puede modificar la fórmula porque ya tiene una acta aprobada'], 403);
        }
      //  return response(['message' => 'El periodo de ingreso de fórmulas ha finalizado'], 403);
        $formula->update($request->get('variable'));

        return response([
            'message' => 'Completado'
        ], 200);
    }

    public function guardarCriterio(Request $request, $id)
    {
        $tiene_acta = Acta::where('curso_programado_id', $id)->where('aprobado', 1)->first();
        if ($tiene_acta) {
            return response(['message' => 'No se puede modificar la fórmula porque ya tiene una acta aprobada'], 403);
        }
      //  return response(['message' => 'El periodo de ingreso de fórmulas ha finalizado'], 403);
        $variable = $request->get('variable');
        $curso = CursoProgramado::findOrFail($id);
        if (guard() == 'docente') {
            if ($curso->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }
        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M'
        ])->lists('Alumno');

        if ($request->get('tipo') == 1) {
            $var = Formula::create([
                'curso_programado_id' => $id, 'variable' => $variable['variable'], 'descripcion' => $variable['descripcion'],
                'peso' => $variable['peso'], 'fecha_programada' => $variable['fecha_programada'], 'tipo' => 1,
                'modificable_hasta' => Carbon::createFromFormat('d/m/Y', $variable['fecha_programada'])->addDays(7)->toDateString(),
                'variable_id' => $request->get('padre')
            ]);
            Formula::where('id', ($request->get('padre')))->first()->update([
                'tipo' => 0
            ]);
            $inserts = [];
            foreach ($alumnos as $alumno) {
                array_push($inserts, [
                    'alumno' => $alumno,
                    'formula_id' => $var->id,
                    'created_at' => Carbon::now()->toDateString(),
                    'updated_at' => Carbon::now()->toDateString(),
                    'valor' => 21
                ]);
            }
            Nota::insert($inserts);

            return response([
                'message' => 'Detalle agregado',
                'variable' => $var
            ], 200);
        } else {
            $var = Formula::create([
                'curso_programado_id' => $id, 'variable' => $variable['variable'], 'descripcion' => $variable['descripcion'],
                'peso' => $variable['peso'], 'fecha_programada' => $variable['fecha_programada'], 'tipo' => count($variable['detalles']) > 0 ? 0 : 1,
                'modificable_hasta' => Carbon::createFromFormat('d/m/Y', $variable['fecha_programada'])->addDays(7)->toDateString(),
                'modificado' => 0,
                'variable_id' => 0
            ]);

            if (count($variable['detalles']) == 0) {
                $inserts = [];
                foreach ($alumnos as $alumno) {
                    array_push($inserts, [
                        'alumno' => $alumno,
                        'formula_id' => $var->id,
                        'created_at' => Carbon::now()->toDateString(),
                        'updated_at' => Carbon::now()->toDateString(),
                        'valor' => 21
                    ]);
                }
                Nota::insert($inserts);
            }
            $peso = 0;
            foreach ($variable['detalles'] as $detalle) {
                $peso = $peso + $detalle['peso'];
            }
            foreach ($variable['detalles'] as $detalle) {
                $det = Formula::create([
                    'curso_programado_id' => $id,
                    'variable' => $detalle['variable'],
                    'peso' => $detalle['peso'] * $var->peso / $peso,
                    'descripcion' => $detalle['descripcion'],
                    'fecha_programada' => $detalle['fecha_programada'],
                    'modificable_hasta' => Carbon::createFromFormat('d/m/Y', $detalle['fecha_programada'])->addDays(7)->toDateString(),
                    'tipo' => 1,
                    'variable_id' => $var->id
                ]);
                $inserts = [];
                foreach ($alumnos as $alumno) {
                    array_push($inserts, [
                        'alumno' => $alumno,
                        'formula_id' => $det->id,
                        'created_at' => Carbon::now()->toDateString(),
                        'updated_at' => Carbon::now()->toDateString(),
                        'valor' => 21
                    ]);
                }
                Nota::insert($inserts);
            }
            return response([
                'message' => 'Detalle agregado',
                'variable' => $var
            ], 200);

        }
        //dd($request->all());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Formula $formula
     * @return \Illuminate\Http\Response
     */
    public function destroy(Formula $formula)
    {
        $formula->delete();
        return response([
            'message' => 'Criterio eliminado'
        ], 200);
    }
}
