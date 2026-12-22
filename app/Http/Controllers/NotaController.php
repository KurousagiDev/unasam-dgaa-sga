<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\Aplazado;
use App\Curso;
use App\CursoProgramado;
use App\Escuela;
use App\Formula;
use App\Nota;
use App\NotaAudit;
use App;
use App\Rendimiento;
use App\Trabajador;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Mail;

use App\Http\Requests;
use Webpatser\Uuid\Uuid;

class NotaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        if (request()->ajax()) {
            $cursos = user()->cursoprogramado(request()->get('semestre'))->select(
                'CursoProgramado',
                'Sede',
                'Escuela',
                'Curricula',
                'Curso',
                'Seccion',
                'Semestre',
                'Trabajador',
                'TrabajadorTeoria',
                'Nombredocente',
                'tipo',
                'Capacidad',
                'modificable',
                'programador_id'
            )->get();
            $cursos->map(function ($curso, $key) {
                return [
                    $curso->escuela_id = $curso->Escuela,
                    $curso->nombre_docente = encode($curso->Nombredocente),
                    $curso->nombre_escuela = $curso->escuela->nombre,
                    $curso->curricula = $curso->Curricula,
                    $curso->curso = trim($curso->Curso),
                    $curso->datoscurso = $curso->datoscurso()->select('Nombre', 'Mascara', 'Escuela', 'Curricula', 'Curso', 'NumeroCreditos', 'HorasPractica', 'HorasTeoria', 'Tipo')->first(),
                    $curso->nombre_curso = $curso->datoscurso->Nombre,
                    $curso->datoscurso->Nombre = encode($curso->datoscurso->Nombre),
                    $curso->datoscurso->Mascara = encode($curso->datoscurso->Mascara),
                    $curso->docente = $curso->Trabajador,
                    $curso->seccion = $curso->Seccion,
                    $curso->curso_programado_id = $curso->CursoProgramado,
                    $curso->tiene_acta = isset($curso->acta) ? ($curso->acta->aprobado ? 2 : 1) : 0,
                    $curso->variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->get(),
                    $curso->notas = Nota::whereIn('formula_id', Formula::where('curso_programado_id', $curso->CursoProgramado)
                        ->lists('id'))->get()->take(10)->chunk($curso->variables->count() > 0 ? $curso->variables->count() : 1)
                    //      ->get()->chunk($curso->variables->count() > 0 ? $curso->variables->count() : 1)
                ];
            });
            //JIC

            return $cursos;
        }
        $cursos = user()->cursoprogramado(config('settings')->semestre)
            ->select(
                'CursoProgramado',
                'Sede',
                'Escuela',
                'Curricula',
                'Curso',
                'Seccion',
                'Semestre',
                'Trabajador',
                'TrabajadorTeoria',
                'Nombredocente',
                'tipo',
                'Capacidad',
                'modificable',
                'programador_id'
            )
            ->get();
        $semestres = user()->cursoprogramado()->select('Semestre')->orderBy('Semestre', 'desc')->distinct()->get()->lists('Semestre');
        $cursos->map(function ($curso, $key) {
            return [
                $curso->escuela_id = $curso->Escuela,
                $curso->Nombredocente = encode($curso->Nombredocente),
                $curso->nombre_docente = encode($curso->Nombredocente),
                $curso->nombre_escuela = $curso->escuela->nombre,
                $curso->datoscurso = $curso->datoscurso()->select('Nombre', 'Mascara', 'Escuela', 'Curricula', 'Curso', 'NumeroCreditos', 'HorasPractica', 'HorasTeoria', 'Tipo')->first(),
                $curso->nombre_curso = $curso->datoscurso->Nombre,

                $curso->datoscurso->Nombre = encode($curso->datoscurso->Nombre),
                $curso->datoscurso->Mascara = encode($curso->datoscurso->Mascara),
                $curso->curricula = $curso->Curricula,
                $curso->curso = trim($curso->Curso),
                $curso->docente = $curso->Trabajador,
                $curso->seccion = $curso->Seccion,
                $curso->curso_programado_id = $curso->CursoProgramado,
                $curso->tiene_acta = isset($curso->acta) ? ($curso->acta->aprobado ? 2 : 1) : 0,
                $curso->variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->get(),
                $curso->notas = Nota::whereIn('formula_id', Formula::where('curso_programado_id', $curso->CursoProgramado)
                    ->lists('id'))->get()->take(10)->chunk($curso->variables->count() > 0 ? $curso->variables->count() : 1)
            ];
        });
        //$cursos = $this->convierteModelosAObjeto($cursos);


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
        //  return;
        $curso = CursoProgramado::findOrFail($request->get('curso'));
        $semestre = $request->get('semestre');
        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso,
            'Seccion' => $curso->Seccion,
            'Escuela' => $curso->Escuela,
            'Curricula' => $curso->Curricula,
            'Semestre' => $semestre,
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
            $nota->alumno = $alumno->getId();
            $nota->nombre_alumno = $alumno->NombreCompleto;
            $nota->variables = collect([]);
            foreach ($variables as $variable) {
                $nota->variables->push($variable);
            }
            $notas->push($nota);
        }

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
    public function show($curso, Request $request)
    {
        $curso_programado = CursoProgramado::find($curso);
        $curso_programado = $this->compararNumeroAlumnos($curso_programado);

        if ($request->has('restore')) {
            $this->restoreNotasEliminadas($curso_programado);
        }

        if (guard() == 'docente') {
            if ($curso_programado->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }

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
        //  return view('pages.nota.show2', compact('notas', 'curso', 'escuela', 'curso_programado', 'variables',  'trabajador'));

        $pdf->loadView('pages.nota.show2', compact('notas', 'curso', 'escuela', 'curso_programado', 'variables', 'trabajador'))->setPaper('a4')->setOrientation('landscape');
        $filename = 'Notas - ' . $curso->Nombre . '.pdf';
        if ($request->has('save')) {
            $pdf->save('res/actas/' . $curso_programado . '-' . $curso_programado->acta->codigo . '.pdf', true);
            return response(['Correcto'], 200);
        }

        return $pdf->stream($filename);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param string $cursoProgramado
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit($cursoProgramado)
    {

        $formulas = Formula::where('curso_programado_id', $cursoProgramado)->lists('id');
        $notas_bd = Nota::whereIn('formula_id', $formulas)->get();

        $curso = CursoProgramado::find($cursoProgramado);

        if (guard() == 'docente') {
            //abort(403, 'Proceso de ingreso de notas finalizado');
            if ($curso->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }

            if (!$curso->no_presencial) {
                //  abort(403, 'El coordinador de nivelación no ha señalado que este curso se puede dictar de manera no presencial.');
            }
        }
        if (guard() == 'admin') {
            if (!user()->administrador()) {
                abort(403, 'No puede acceder a este módulo');
            }
        }

        if ($curso->acta) {
            if ($curso->acta->aprobado) {
                return response(['No puede modificar esta acta'], 403);
            }
        }

        $curso = $this->compararNumeroAlumnos($curso);
        $this->repairSecciones($curso);
        if (!$curso->correcto) {
            $this->reparaAlumnos($curso);
        }


        $alumnos_rendimientos = Rendimiento::select('Alumno', 'Rendimiento')->where([
            'Curso' => $curso->Curso,
            'Seccion' => $curso->Seccion,
            'Escuela' => $curso->Escuela,
            'Curricula' => $curso->Curricula,
            'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M'
        ])->get();

        $rendimientos_inhabilitados = collect(DB::connection('sqlsrv')->table('asistencia.alumnos_inhabilitados')
            ->whereIn('rendimiento_id', $alumnos_rendimientos->pluck('Rendimiento')->toArray())
            ->whereNull('deleted_at')->get());


        $alumnos = Alumno::whereIn('Alumno', $alumnos_rendimientos->pluck('Alumno')->toArray())->orderBy('NombreCompleto')->get();

        // Asigna el rendimiento a cada alumno
        $alumnos->map(function ($alumno) use ($alumnos_rendimientos) {
            $alumno->rendimiento_id = $alumnos_rendimientos->whereLoose('Alumno', $alumno->alumno)->first()->Rendimiento;
            return $alumno;
        });

        // Busca si el alumno tiene un rendimiento inhabilitado
        $alumnos->map(function ($alumno) use ($rendimientos_inhabilitados) {
            $alumno->inhabilitado = $rendimientos_inhabilitados->whereLoose('rendimiento_id', $alumno->rendimiento_id)->first() ? true : false;
            return $alumno;
        });


        $variables = Formula::where('curso_programado_id', $cursoProgramado)->where('variable_id', 0)->get();
        $variables->map(function ($variable) {
            $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get()->toArray();
        });

        if ($notas_bd->count() == 0) {
            $notas_bd = $this->insertNotas($cursoProgramado, $alumnos, $formulas);
        }

        $notas = json_encode($this->getNotas($alumnos, $variables, $notas_bd));
        $semestre = $curso->Semestre;
        // Legacy UI; la UI activa está en trabajador.nota
        return view('pages.nota.edit', compact('curso', 'semestre', 'variables', 'alumnos', 'notas'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  string $curso
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $curso)
    {
        $cursoP = CursoProgramado::find($curso);

        if ($cursoP->acta) {
            if ($cursoP->acta->aprobado) {
                return response(['No puede modificar esta acta'], 403);
            }
        }


        $vars = Formula::where('curso_programado_id', $curso)->get();


        if (!request()->cookie('laravel_device_new') || request()->cookie('laravel_device_new') == 'Not set' || request()->cookie('laravel_device_new') == 'Not set2'){
            abort(403, 'No puede modificar las notas desde este dispositivo. Salga del sistema y vuelva a ingresar.');
        }

        $ids = $this->updateNotas($request, $vars, $curso);

        $this->updateFechaModificacionFormulas($ids);

        $this->queueNotasEmail($curso);
    }

    public function queueNotasEmail($curso)
    {
        $data = [
            'curso_programado_id' => $curso,
            'usuario_id' => user()->getId(),
            'usuario_type' => get_class(user()),
            'fecha' => Carbon::now()->toDateTimeString(),
            'created_at' => Carbon::now()->toDateTimeString(),
            'ip' => request()->ip(),
            'device' => request()->cookie('laravel_device_new') ?: 'Desconocido'
        ];
        $nota_ingresada = DB::connection('sqlsrv')->table('audit.notas_ingresadas')->insert($data);

        $curso_programado = CursoProgramado::find($curso);
        $trabajador = Trabajador::where('Trabajador', $curso_programado->TrabajadorTeoria)->first();
        $email = $trabajador->email_verificado;
        $curso = $curso_programado->datoscurso;
        if (!$email) {
            return;
        }
        Mail::send('mail.docentes.cambio_notas', [
            'data' => $data,
            'logo_url' => url('/images/logo_frase.png'),
            'curso' => $curso,
            'trabajador' => $trabajador,
            'curso_programado' => $curso_programado,
        ], function ($message) use ($email) {
            $message->from(env('MAIL_FROM_ADDRESS'), 'Oficina General de Estudios UNASAM');
            $message->to($email)->subject('Cambio de notas');
        });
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

    public function repairSecciones(CursoProgramado $curso)
    {
        // $curso = CursoProgramado::find($curso);
        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso,
            'Seccion' => $curso->Seccion,
            'Escuela' => $curso->Escuela,
            'Curricula' => $curso->Curricula,
            'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M'
        ])->lists('Alumno');
        $formulas = Formula::where('curso_programado_id', $curso->CursoProgramado)->lists('id');
        $notas = Nota::whereNotIn('alumno', $alumnos)->whereIn('formula_id', $formulas)->delete();
        return redirect(route('nota.index'));
    }

    public function repairNumeroAlumnos($curso)
    {
        $curso = CursoProgramado::find($curso);
        $curso = $this->compararNumeroAlumnos($curso);
        //  return $curso;
        if ($curso->correcto) {
            return redirect(route('nota.index'));
        }
        $this->reparaAlumnos($curso);
        $this->repairSecciones($curso);

        return redirect(route('nota.index'));
    }

    /**
     * @param $alumnos
     * @param $variables
     * @param $notas_bd
     * @return array
     */
    public function getNotas($alumnos, $variables, $notas_bd, $curso = '')
    {
        $notas = [];
        if ($curso) {
            $aplazados = Aplazado::where('curso_programado_id', $curso->CursoProgramado)->get();
        }
        foreach ($alumnos as $key => $alumno) {
            $nota = [];
            $nota['alumno'] = $alumno->getId();
            $nota['nombre_alumno'] = $alumno->NombreCompleto;
            $nota['inhabilitado'] = $alumno->inhabilitado;
            $nota['variables'] = [];

            if ($curso) {
                $aplazado = $aplazados->whereLoose('alumno', $alumno->getId())->first();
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
     * @param Request $request
     * @param $vars
     * @return array
     */
    public function updateNotas($request, $vars, $curso)
    {
        $ids = [];
        NotaAudit::where('curso_programado_id', $curso)->delete();
        $notas_audit = collect();
        $batch = rand(1, 1000);
        foreach ($request->get('notas') as $variables) {

            if (isset($variables['inhabilitado']) && $variables['inhabilitado'] && !user()->administrador()) {
                continue;
            }

            foreach ($variables['variables'] as $variable) {


                if ($variable['tipo'] == 1) {
                    $nota = Nota::where('alumno', $variables['alumno'])->where('formula_id', $variable['id'])->first();
                    if ($nota) {
                        $formulaVar = $vars->whereLoose('id', $variable['id'])->first();
                        if (($formulaVar && $formulaVar->sigueModificable()) || $nota->modificable) {
                            $nota->update([
                                'valor' => ($variable['valor'] === null || $variable['valor'] === '') ? '21' : $variable['valor']
                            ]);
                            array_push($ids, $variable['id']);
                        }
                    } else {
                        $nota = Nota::create([
                            'alumno' => $variables['alumno'],
                            'formula_id' => $variable['id'],
                            'modificable' => 1
                        ]);
                    }

                    $notas_audit->push([
                        'alumno_id' => $variables['alumno'],
                        'formula_id' => $variable['id'],
                        'variable' => $variable['variable'],
                        'tipo' => $variable['tipo'] == 1 ? 'General' : 'Detalle',
                        'usuario_id' => user()->getId(),
                        'curso_programado_id' => $curso,
                        'valor' => $variable['valor'],
                        'created_at' => Carbon::now(),
                        // batch = random number between 1 and 1000
                        'batch' => $batch,
                        'device' => $request->cookie('laravel_device_new') ?: 'Not set',
                        'ip' => $request->ip()
                    ]);
                }

                foreach ($variable['detalles'] as $nota) {
                    $detalle = Nota::where('alumno', $variables['alumno'])->where('formula_id', $nota['id'])->first();

                    $formulaDet = $vars->whereLoose('id', $nota['id'])->first();
                    if (($formulaDet && $formulaDet->sigueModificable()) || ($detalle && $detalle->modificable)) {
                        if ($detalle) {
                            $detalle->update([
                                'valor' => ($nota['valor'] === null || $nota['valor'] === '') ? '21' : $nota['valor']
                            ]);
                            array_push($ids, $nota['id']);
                        } else {
                            $detalle = Nota::create([
                                'alumno' => $variables['alumno'],
                                'formula_id' => $nota['id'],
                                'modificable' => 1
                            ]);
                        }
                    }
                    $notas_audit->push([
                        'alumno_id' => $variables['alumno'],
                        'formula_id' => $nota['id'],
                        'variable' => $nota['variable'],
                        'tipo' => $nota['tipo'] == 1 ? 'General' : 'Detalle',
                        'usuario_id' => user()->getId(),
                        'curso_programado_id' => $curso,
                        'valor' => $nota['valor'],
                        'created_at' => Carbon::now(),
                        'batch' => $batch,
                        'device' => $request->cookie('laravel_device_new') ?: 'Not set',
                        'ip' => $request->ip()
                    ]);
                }
            }
        }
        $chunks = collect($notas_audit)->chunk(100);
        foreach ($chunks as $chunk) {
            NotaAudit::insert($chunk->toArray());
        }


        return $ids;
    }

    /**
     * @param $vars
     */
    private function updateFechaModificacionFormulas($vars)
    {
        $vars = Formula::whereIn('id', array_unique($vars))->get();
        foreach ($vars as $var) {
            if ($var->modificado == 0) {
                Formula::where('id', $var->id)->update([
                    'modificado' => true,
                    // 'modificable_hasta' => Carbon::parse(Nota::where('formula_id', $var->id)->max('updated_at'))->addDays(2)->toDateTimeString()
                ]);
            }
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int $curso
     * @return \Illuminate\Http\Response
     */
    public function show2($curso, Request $request)
    {
        $correcto = $request->get('correcto');
        $curso_programado = CursoProgramado::find($curso);
        $curso_programado = $this->compararNumeroAlumnos($curso_programado);
        $this->repairSecciones($curso);
        if (!$curso_programado->correcto) {
            $this->reparaAlumnos($curso_programado);
            $this->repairSecciones($curso);
        }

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

        $pdf->loadView('pages.nota.show3', compact('notas', 'curso', 'escuela', 'curso_programado', 'variables', 'trabajador'))->setPaper('a4')->setOrientation('landscape');
        $filename = 'Notas - ' . $curso->Nombre . '.pdf';
        if ($request->has('save')) {
            $pdf->save('res/actas/' . $curso_programado . '-' . $curso_programado->acta->codigo . '.pdf', true);
            return response(['Correcto'], 200);
        }

        return view('pages.nota.show3', compact('notas', 'curso', 'escuela', 'curso_programado', 'variables', 'trabajador', 'correcto'));

        return $pdf->stream($filename);
    }

    /**
     * @param $cursoProgramado
     * @param $alumnos
     * @param $formulas
     * @return mixed
     */
    public function insertNotas($cursoProgramado, $alumnos, $formulas)
    {
        $vars = Formula::where('curso_programado_id', $cursoProgramado)->where('tipo', 1)->get();

        $inserts = [];
        foreach ($alumnos as $alumno) {
            foreach ($vars as $variable) {
                array_push($inserts, [
                    'alumno' => $alumno->alumno,
                    'formula_id' => $variable->id,
                    'created_at' => Carbon::now()->toDateString(),
                    'updated_at' => Carbon::now()->toDateString(),
                    'valor' => 21
                ]);
            }
        }
        Nota::insert($inserts);
        $notas_bd = Nota::whereIn('formula_id', $formulas)->get();
        return $notas_bd;
    }

    private function compararNumeroAlumnos($curso)
    {
        $alumnosMatriculados = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso,
            'Seccion' => $curso->Seccion,
            'Escuela' => $curso->Escuela,
            'Curricula' => $curso->Curricula,
            'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M'
        ])->orderBy('Alumno')->lists('Alumno');
        $formulas = Formula::where('curso_programado_id', $curso->CursoProgramado)->lists('id');

        $alumnosConNotas = Nota::whereIn('alumno', $alumnosMatriculados)->whereIn('formula_id', $formulas)->select('alumno')
            ->distinct()->orderBy('alumno')->lists('alumno');

        $curso->alumnos_matriculados = $alumnosMatriculados;
        $curso->alumnos_con_notas = $alumnosConNotas;
        $curso->correcto = $alumnosConNotas == $alumnosMatriculados;

        return $curso;
    }

    private function reparaAlumnos($curso)
    {
        $formulas = Formula::where('curso_programado_id', $curso->CursoProgramado)->lists('id');

        $alumnosMatriculados = $curso->alumnos_matriculados->toArray();
        $alumnosConNotas = $curso->alumnos_con_notas->toArray();
        // dd($alumnosMatriculados, $alumnosConNotas);
        $alumnosMatriculadosSinNotas = array_diff($alumnosMatriculados, $alumnosConNotas);
        $alumnosNoMatriculados = array_diff($alumnosConNotas, $alumnosMatriculados);

        Nota::whereIn('formula_id', $formulas)->whereIn('alumno', $alumnosNoMatriculados)->delete();

        if (count($alumnosMatriculadosSinNotas) === 0) {
            return;
        }

        $notas = [];
        foreach ($formulas as $formula) {
            foreach ($alumnosMatriculadosSinNotas as $alumno) {
                array_push($notas, [
                    'valor' => 21,
                    'alumno' => $alumno,
                    'formula_id' => $formula,
                    'created_at' => Carbon::now()->toDateString(),
                    'updated_at' => Carbon::now()->toDateString(),
                    'modificable' => true
                ]);
            }
        }
        if (count($notas)) {
            Nota::insert($notas);
        }
    }

    private function restoreNotasEliminadas($curso)
    {
        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso,
            'Seccion' => $curso->Seccion,
            'Escuela' => $curso->Escuela,
            'Curricula' => $curso->Curricula,
            'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M'
        ])->lists('Alumno');
        $formulas = Formula::where('curso_programado_id', $curso->CursoProgramado)->lists('id');

        // Alumnos que tengan al menos una nota (entre 0 y 20) en la tabla Nota
        $alumnos_con_notas = Nota::whereIn('formula_id', $formulas)->whereBetween('valor', [0, 20])->select('alumno')->distinct()->pluck('alumno');
        $alumnos_sin_notas = $alumnos->diff($alumnos_con_notas);
        $notas = Nota::whereIn('alumno', $alumnos_sin_notas)->whereIn('formula_id', $formulas)->whereBetween('valor', [0, 20])->restore();
        return $notas;
    }
}
