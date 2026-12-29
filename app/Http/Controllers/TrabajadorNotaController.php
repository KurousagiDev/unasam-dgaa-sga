<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\Aplazado;
use App\Curso;
use App\CursoProgramado;
use App\Escuela;
use App\Formula;
use App\Nota;
use App;
use App\Rendimiento;
use App\Trabajador;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\NotaAudit;
use DB;

use App\Http\Requests;

class TrabajadorNotaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador)
    {

        if (guard() == 'docente') {
            if ($trabajador->Trabajador != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }
        if(user()->esConsultas()){
            abort(403);
        }

        if (request()->ajax()) {
            $cursos = $trabajador->cursoprogramado(request()->get('semestre'))->select('CursoProgramado','Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria',
                'Nombredocente', 'tipo', 'Capacidad', 'modificable', 'programador_id')->get();
            $cursos->map(function ($curso, $key) {
                return [
                    $curso->escuela_id = $curso->Escuela,
                    $curso->nombre_docente = encode($curso->Nombredocente),
                    $curso->nombre_escuela = $curso->escuela->nombre,
                    $curso->datoscurso = $curso->datoscurso()->select('Nombre','Mascara','Escuela','Curricula','Curso','NumeroCreditos','HorasPractica','HorasTeoria','Tipo')->first(),
                    $curso->nombre_curso = $curso->datoscurso->Nombre,
                    $curso->datoscurso->Nombre = encode($curso->datoscurso->Nombre),
                    $curso->datoscurso->Mascara = encode($curso->datoscurso->Mascara),
                    $curso->curricula = $curso->Curricula,
                    $curso->curso = trim($curso->Curso),
                    $curso->docente = $curso->Trabajador,
                    $curso->seccion = $curso->Seccion,
                    $curso->curso_programado_id = $curso->CursoProgramado,
                    $curso->tiene_acta = isset($curso->acta) ? ($curso->acta->aprobado ? 2 : 1) : 0,
                    $curso->acta = $curso->acta,
                    $curso->variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->get(),
                    $curso->notas = Nota::whereIn('formula_id', Formula::where('curso_programado_id', $curso->CursoProgramado)
                            ->lists('id'))->get()->take(10)->chunk($curso->variables->count() > 0 ? $curso->variables->count() : 1)
                ];
            });
            return $cursos;
        }
        $cursos = $trabajador->cursoprogramado(config('settings')->semestre)->select('CursoProgramado','Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria',
            'Nombredocente', 'tipo', 'Capacidad', 'modificable', 'programador_id')->get();
        $semestres = $trabajador->cursoprogramado()->select('Semestre')->orderBy('Semestre', 'desc')->distinct()->get()->lists('Semestre');
        $cursos->map(function ($curso, $key) {
            return [
                $curso->escuela_id = $curso->Escuela,
                $curso->nombre_docente = encode($curso->Nombredocente),
                $curso->nombre_escuela = $curso->escuela->nombre,
                $curso->datoscurso = $curso->datoscurso()->select('Nombre','Mascara','Escuela','Curricula','Curso','NumeroCreditos','HorasPractica','HorasTeoria','Tipo')->first(),
                $curso->nombre_curso = $curso->datoscurso->Nombre,
                $curso->datoscurso->Nombre = encode($curso->datoscurso->Nombre),
                $curso->datoscurso->Mascara = encode($curso->datoscurso->Mascara),
                $curso->curricula = $curso->Curricula,
                $curso->curso = trim($curso->Curso),
                $curso->docente = $curso->Trabajador,
                $curso->seccion = $curso->Seccion,
                $curso->curso_programado_id = $curso->CursoProgramado,
                $curso->tiene_acta = isset($curso->acta) ? ($curso->acta->aprobado ? 2 : 1) : 0,
                $curso->acta = $curso->acta,
                $curso->variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->get(),
                $curso->notas = Nota::whereIn('formula_id', Formula::where('curso_programado_id', $curso->CursoProgramado)
                        ->lists('id'))->get()->take(10)->chunk($curso->variables->count() > 0 ? $curso->variables->count() : 1)
            ];
        });


        return view('pages.trabajador.nota.index', compact('cursos', 'semestres', 'trabajador'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function create(Trabajador $trabajador, Request $request)
    {
        if(user()->esConsultas()){
            abort(403);
        }

        $curso = CursoProgramado::findOrFail($request->get('curso'));
        if (guard() == 'docente') {
            if ($curso->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }
        $semestre = $request->get('semestre');
        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso, 'Seccion' => $curso->Seccion, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $semestre,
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

        return view('pages.trabajador.nota.create', compact('curso', 'semestre', 'variables', 'alumnos', 'notas', 'trabajador'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Trabajador $trabajador, Request $request)
    {
        if(user()->esConsultas()){
            abort(403);
        }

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

        return response(['message' => 'Notas registradas'], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int $curso
     * @return \Illuminate\Http\Response
     */
    public function show(Trabajador $trabajador, $curso, Request $request)
    {
        $curso_programado = CursoProgramado::find($curso);
        $curso_programado = $this->compararNumeroAlumnos($curso_programado);
        if (guard() == 'docente') {
            if ($curso_programado->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }
        if (!$curso_programado->correcto) {
            $this->reparaAlumnos($curso_programado);
            $this->sincronizarNotasSeccion($curso_programado);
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
        $trabajadorPdf = Trabajador::where('Trabajador', $curso_programado->Trabajador)->first();

        $pdf = App::make('snappy.pdf.wrapper');
        $pdf->setOption('enable-javascript', true);
        $pdf->setOption('javascript-delay', 2000);
        $pdf->setOption('no-stop-slow-scripts', true);

        $trabajador = $trabajadorPdf;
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
    public function edit(Trabajador $trabajador, $cursoProgramado)
    {
        if (user()->esConsultas()) {
            abort(403);
        }

        $formulas = Formula::where('curso_programado_id', $cursoProgramado)->lists('id');
        $notas_bd = Nota::whereIn('formula_id', $formulas)->get();

        $curso = CursoProgramado::find($cursoProgramado);
        if (guard() == 'docente') {
            if ($curso->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }
        if (guard() == 'admin') {
            if (!user()->administrador()) {
                abort(403, 'No puede acceder a este módulo');
            }
        }
        if ($curso->acta && $curso->acta->aprobado) {
            return response(['No puede modificar esta acta'], 403);
        }

        $curso = $this->compararNumeroAlumnos($curso);
        $this->sincronizarNotasSeccion($curso);
        if (!$curso->correcto) {
            $this->reparaAlumnos($curso);
        }

        $alumnos_rendimientos = Rendimiento::select('Alumno', 'Rendimiento')->where([
            'Curso' => $curso->Curso, 'Seccion' => $curso->Seccion, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M'
        ])->get();

        $rendimientos_inhabilitados = collect(DB::connection('sqlsrv')->table('asistencia.alumnos_inhabilitados')
            ->whereIn('rendimiento_id', $alumnos_rendimientos->pluck('Rendimiento')->toArray())
            ->whereNull('deleted_at')->get());

        $alumnos = Alumno::whereIn('Alumno', $alumnos_rendimientos->pluck('Alumno')->toArray())->orderBy('NombreCompleto')->get();

        $alumnos->map(function ($alumno) use ($alumnos_rendimientos) {
            $alumno->rendimiento_id = $alumnos_rendimientos->whereLoose('Alumno', $alumno->alumno)->first()->Rendimiento;
            return $alumno;
        });

        $alumnos->map(function ($alumno) use ($rendimientos_inhabilitados) {
            $alumno->inhabilitado = $rendimientos_inhabilitados->whereLoose('rendimiento_id', $alumno->rendimiento_id)->first() ? true : false;
            return $alumno;
        });

        $variables = Formula::where('curso_programado_id', $cursoProgramado)->where('variable_id', 0)->get();
        $variables->map(function ($variable) {
            $detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get();
            // Persistir fechas efectivas si aún tienen el default 2100
            foreach ($detalles as $det) {
                $raw = isset($det->getAttributes()['modificable_hasta']) ? $det->getAttributes()['modificable_hasta'] : null;
                if (!$raw || \Carbon\Carbon::parse($raw)->year >= 2100) {
                    $det->recalcularModificableHasta();
                }
            }
            $rawPadre = isset($variable->getAttributes()['modificable_hasta']) ? $variable->getAttributes()['modificable_hasta'] : null;
            if (!$rawPadre || \Carbon\Carbon::parse($rawPadre)->year >= 2100) {
                $variable->recalcularModificableHasta();
            }
            $variable->detalles = array_map(function ($row) {
                return Formula::normalizarArrayModificable($row);
            }, $detalles->toArray());
        });

        if ($notas_bd->count() == 0) {
            $notas_bd = $this->insertNotas($cursoProgramado, $alumnos, $formulas);
        }

        $notas = json_encode($this->getNotas($alumnos, $variables, $notas_bd));
        $semestre = $curso->Semestre;
        $curso->nombre_curso = $curso->datoscurso ? encode($curso->datoscurso->Nombre) : '';
        $curso->nombre_escuela = $curso->escuela ? $curso->escuela->nombre : '';
        $curso->seccion = $curso->Seccion;

        return view('pages.trabajador.nota.edit', compact('curso', 'semestre', 'variables', 'alumnos', 'notas', 'trabajador'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  string $curso
     * @return \Illuminate\Http\Response
     */
    public function update(Trabajador $trabajador, Request $request, $curso)
    {
        if (user()->esConsultas()) {
            abort(403);
        }

        $cursoProgramado = CursoProgramado::find($curso);
        if (guard() == 'docente') {
            if ($cursoProgramado->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }
        if (guard() == 'admin' && !user()->administrador()) {
            abort(403, 'No puede acceder a este módulo');
        }
        if ($cursoProgramado->acta && $cursoProgramado->acta->aprobado) {
            return response(['No puede modificar esta acta'], 403);
        }

        $vars = Formula::where('curso_programado_id', $curso)->get();

        if (!request()->cookie('laravel_device_new') || request()->cookie('laravel_device_new') == 'Not set' || request()->cookie('laravel_device_new') == 'Not set2') {
            abort(403, 'No puede modificar las notas desde este dispositivo. Salga del sistema y vuelva a ingresar.');
        }

        $ids = $this->updateNotas($request, $vars, $curso);

        $this->updateFechaModificacionFormulas($ids);

        $controller = new NotaController();
        $controller->queueNotasEmail($curso);

        return response(['message' => 'Notas guardadas'], 200);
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

    /**
     * Sincroniza notas huérfanas (alumnos fuera de sección). Uso interno; sin ruta pública migrada.
     */
    protected function sincronizarNotasSeccion(CursoProgramado $curso)
    {
        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso, 'Seccion' => $curso->Seccion, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M'
        ])->lists('Alumno');
        $formulas = Formula::where('curso_programado_id', $curso->CursoProgramado)->lists('id');
        Nota::whereNotIn('alumno', $alumnos)->whereIn('formula_id', $formulas)->delete();
    }

    public function repairSecciones(CursoProgramado $curso)
    {
        $this->sincronizarNotasSeccion($curso);
        return redirect(route('trabajador.nota.index', $curso->TrabajadorTeoria ?: $curso->Trabajador));
    }

    public function repairNumeroAlumnos($curso)
    {
        $curso = CursoProgramado::find($curso);
        $curso = $this->compararNumeroAlumnos($curso);
        $trabajadorId = $curso->TrabajadorTeoria ?: $curso->Trabajador;
        if ($curso->correcto) {
            return redirect(route('trabajador.nota.index', $trabajadorId));
        }
        $this->reparaAlumnos($curso);
        $this->sincronizarNotasSeccion($curso);

        return redirect(route('trabajador.nota.index', $trabajadorId));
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

        foreach ($alumnos as $key => $alumno) {
            $nota = [];
            $nota['alumno'] = $alumno->getId();
            $nota['nombre_alumno'] = $alumno->NombreCompleto;
            $nota['variables'] = [];
            $nota['inhabilitado'] = $alumno->inhabilitado;

            if ($curso) {
                $aplazado = Aplazado::where('alumno', $alumno->getId())->where('curso_programado_id', $curso->CursoProgramado)->first();
                $nota['sustitutorio'] = $aplazado ? $aplazado->sustitutorio : '--';
                $nota['nota_id'] = $aplazado ? $aplazado->nota_id : '0';
                $nota['variable_sustituida'] = $aplazado ? $aplazado->variable : '--';
                $nota['aplazado'] = $aplazado ? $aplazado->aplazado : '--';
            }

            foreach ($variables as $key2 => $variable) {
                $arr = Formula::normalizarArrayModificable($variable->toArray());
                if (!empty($arr['detalles']) && is_array($arr['detalles'])) {
                    $arr['detalles'] = array_map(function ($d) {
                        return Formula::normalizarArrayModificable($d);
                    }, $arr['detalles']);
                }
                array_push($nota['variables'], $arr);
            }

            array_push($notas, $nota);
        }

        foreach ($notas as $key => $nota) {
            foreach ($nota['variables'] as $key2 => $variable) {
                if ($variable['tipo'] == 1) {
                    $nota_bd = $notas_bd->whereLoose('formula_id', $variable['id'])->whereLoose('alumno', $nota['alumno'])->first();
                    $notas[$key]['variables'][$key2]['valor'] = $nota_bd ? $nota_bd->valor : '';
                    $notas[$key]['variables'][$key2]['nota_id'] = $nota_bd ? $nota_bd->id : 0;
                    $notas[$key]['variables'][$key2]['modificable'] = $nota_bd ? $nota_bd->modificable : 0;
                } else {
                    foreach ($variable['detalles'] as $key3 => $detalle) {
                        $nota_bd = $notas_bd->whereLoose('formula_id', $detalle['id'])->whereLoose('alumno', $nota['alumno'])->first();
                        $notas[$key]['variables'][$key2]['detalles'][$key3]['valor'] = $nota_bd ? ($nota_bd->valor > 20?'':$nota_bd->valor) : '';
                        $notas[$key]['variables'][$key2]['detalles'][$key3]['nota_id'] = $nota_bd ? $nota_bd->id : '';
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
        $notasRequest = $request->get('notas');
        $formulasConNota = $this->idsFormulasConNotaIngresada($notasRequest);
        foreach ($notasRequest as $variables) {
            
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
                                'valor' => $this->valorParaGuardar($variable['valor'], isset($formulasConNota[$variable['id']]))
                            ]);
                            array_push($ids, $variable['id']);
                        }
                    }
                    else {
                        $nota = Nota::create([
                            'alumno' =>  $variables['alumno'],
                            'formula_id' => $variable['id'],
                            'modificable' => 1
                        ]);
                    }

                    $notas_audit->push([
                        'alumno_id' =>  $variables['alumno'],
                        'formula_id' => $variable['id'],
                        'variable' => $variable['variable'],
                        'tipo' => $variable['tipo'] == 1 ? 'General' : 'Detalle',
                        'usuario_id' => user()->getId(),
                        'curso_programado_id' => $curso,
                        'valor' => $variable['valor'],
                        'created_at' => Carbon::now(),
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
                                'valor' => $this->valorParaGuardar($nota['valor'], isset($formulasConNota[$nota['id']]))
                            ]);
                            array_push($ids, $nota['id']);
                        }
                        else {
                            $detalle = Nota::create([
                                'alumno' =>  $variables['alumno'],
                                'formula_id' => $nota['id'],
                                'modificable' => 1
                            ]);
                        }
                    }
                    $notas_audit->push([
                        'alumno_id' =>  $variables['alumno'],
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
    public function show2(Trabajador $trabajador, $curso, Request $request)
    {
        $curso_programado = CursoProgramado::find($curso);
        if (guard() == 'docente' && $curso_programado && $curso_programado->TrabajadorTeoria != user()->getId()) {
            return response('No puede acceder', 403);
        }

        $correcto = $request->get('correcto');
        $curso_programado = $this->compararNumeroAlumnos($curso_programado);
        $this->sincronizarNotasSeccion($curso_programado);
        if (!$curso_programado->correcto) {
            $this->reparaAlumnos($curso_programado);
            $this->sincronizarNotasSeccion($curso_programado);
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

        //   $correcto = $request->get('correcto');
        // dd($correcto);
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
            'Curso' => $curso->Curso, 'Seccion' => $curso->Seccion, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $curso->Semestre,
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

    /**
     * Diagnóstico, por alumno, de la excepción notas.modificable.
     * Solo administradores. No repara ni inserta filas.
     */
    public function diagnostico(Trabajador $trabajador, $cursoProgramado)
    {
        $curso = $this->cursoParaDiagnostico($cursoProgramado);
        $diagnostico = $this->armarDiagnosticoNotas($curso);

        return view('pages.trabajador.nota.diagnostico', compact('trabajador', 'curso', 'diagnostico'));
    }

    /**
     * Quita la excepción de todas las notas del curso: modificable = 0.
     * No cambia valores ni fechas máximas.
     */
    public function corregirModificable(Trabajador $trabajador, $cursoProgramado)
    {
        $curso = $this->cursoParaDiagnostico($cursoProgramado);
        $formulaIds = Formula::where('curso_programado_id', $curso->CursoProgramado)->lists('id');

        $afectadas = 0;
        if (count($formulaIds)) {
            $afectadas = Nota::whereIn('formula_id', $formulaIds)
                ->where('modificable', 1)
                ->update(['modificable' => 0]);
        }

        return redirect()
            ->route('trabajador.nota.diagnostico', [$trabajador, $curso->CursoProgramado])
            ->with('status', 'Se marcaron ' . $afectadas . ' nota(s) como no modificables. Los valores y las fechas máximas no cambiaron.')
            ->with('alert', 'success');
    }

    /**
     * Abre celdas bloqueadas por fila duplicada vacía.
     * Elimina duplicadas vacías y marca modificable la fila que usa el ingreso si está vacía y cerrada.
     */
    public function abrirCeldasBloqueadas(Trabajador $trabajador, $cursoProgramado)
    {
        $curso = $this->cursoParaDiagnostico($cursoProgramado);
        $resultado = $this->aplicarAperturaCeldasBloqueadas($curso);

        $mensaje = 'Se abrieron ' . $resultado['abiertas']
            . ' celda(s) y se eliminaron ' . $resultado['eliminadas']
            . ' fila(s) duplicada(s) vacía(s).';
        if ($resultado['omitidos'] > 0) {
            $mensaje .= ' Se omitieron ' . $resultado['omitidos']
                . ' grupo(s) porque una fila duplicada tiene nota.';
        }
        $mensaje .= ' Los valores y las fechas máximas no cambiaron.';

        return redirect()
            ->route('trabajador.nota.diagnostico', [$trabajador, $curso->CursoProgramado])
            ->with('status', $mensaje)
            ->with('alert', 'success');
    }

    /**
     * @param mixed $cursoProgramado
     * @return CursoProgramado
     */
    private function cursoParaDiagnostico($cursoProgramado)
    {
        if (!user() || !user()->administrador()) {
            abort(403, 'Solo administradores pueden ver este diagnóstico');
        }

        $curso = CursoProgramado::findOrFail($cursoProgramado);
        $curso->nombre_curso = $curso->datoscurso ? encode($curso->datoscurso->Nombre) : '';
        $curso->nombre_escuela = $curso->escuela ? $curso->escuela->nombre : '';
        $curso->seccion = $curso->Seccion;

        return $curso;
    }

    /**
     * @param CursoProgramado $curso
     * @return array
     */
    private function armarDiagnosticoNotas(CursoProgramado $curso)
    {
        $formulas = Formula::where('curso_programado_id', $curso->CursoProgramado)->orderBy('id')->get();
        $porId = [];
        foreach ($formulas as $formula) {
            $porId[$formula->id] = $formula;
        }

        $evaluaciones = [];
        $hojaIds = [];
        foreach ($formulas as $formula) {
            if ((int) $formula->tipo !== 1) {
                continue;
            }
            $rawFecha = isset($formula->getAttributes()['fecha_programada']) ? $formula->getAttributes()['fecha_programada'] : null;
            $rawHasta = isset($formula->getAttributes()['modificable_hasta']) ? $formula->getAttributes()['modificable_hasta'] : null;
            $hasta = $formula->modificableHastaEfectivo();
            $padre = ($formula->variable_id && isset($porId[$formula->variable_id])) ? $porId[$formula->variable_id] : null;
            $fechaProgramada = '—';
            if ($rawFecha) {
                try {
                    $fechaProgramada = Carbon::parse($rawFecha)->format('d/m/Y');
                } catch (\Exception $e) {
                    $fechaProgramada = (string) $rawFecha;
                }
            }
            $evaluaciones[] = [
                'id' => $formula->id,
                'variable' => $formula->variable,
                'descripcion' => $formula->descripcion,
                'padre' => $padre ? $padre->variable : null,
                'padre_descripcion' => $padre ? $padre->descripcion : null,
                'fecha_programada' => $fechaProgramada,
                'fecha_maxima' => $hasta ? $hasta->format('d/m/Y') : '—',
                'vigente' => $formula->sigueModificable(),
                'fecha_default' => !$rawHasta || Carbon::parse($rawHasta)->year >= 2100,
                'excepciones' => 0,
                'a_abrir' => 0,
            ];
            $hojaIds[] = $formula->id;
        }

        $rendimientos = Rendimiento::select('Alumno', 'Rendimiento')->where([
            'Curso' => $curso->Curso,
            'Seccion' => $curso->Seccion,
            'Escuela' => $curso->Escuela,
            'Curricula' => $curso->Curricula,
            'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M',
        ])->get();

        $inhabilitados = collect(DB::connection('sqlsrv')->table('asistencia.alumnos_inhabilitados')
            ->whereIn('rendimiento_id', $rendimientos->pluck('Rendimiento')->toArray())
            ->whereNull('deleted_at')
            ->get());

        $alumnos = Alumno::whereIn('Alumno', $rendimientos->pluck('Alumno')->toArray())
            ->orderBy('NombreCompleto')
            ->get();

        $notas = count($hojaIds)
            ? Nota::whereIn('formula_id', $hojaIds)->orderBy('id')->get()
            : collect();

        $notasPorAlumno = [];
        $filasModificables = 0;
        foreach ($notas as $nota) {
            $esModificable = $this->notaMarcadaModificable($nota->modificable);
            if ($esModificable) {
                $filasModificables++;
            }
            $clave = $this->claveAlumno($nota->alumno);
            if (!isset($notasPorAlumno[$clave])) {
                $notasPorAlumno[$clave] = [];
            }
            if (!isset($notasPorAlumno[$clave][$nota->formula_id])) {
                $notasPorAlumno[$clave][$nota->formula_id] = [];
            }
            $notasPorAlumno[$clave][$nota->formula_id][] = [
                'id' => $nota->id,
                'valor' => $this->textoValorNota($nota->valor),
                'vacio' => $this->notaVacia($nota->valor),
                'modificable' => $esModificable,
                'created_at' => $nota->created_at ? Carbon::parse($nota->created_at)->format('d/m/Y') : '—',
            ];
        }

        $filasDuplicadas = 0;
        foreach ($notasPorAlumno as $porFormula) {
            foreach ($porFormula as $grupoNotas) {
                if (count($grupoNotas) > 1) {
                    $filasDuplicadas += count($grupoNotas) - 1;
                }
            }
        }

        $clavesMatricula = [];
        $filas = [];
        $alumnosConExcepcion = 0;
        $celdasAAbrir = 0;
        $duplicadasEliminables = 0;
        $gruposOmitidos = 0;
        foreach ($alumnos as $alumno) {
            $clave = $this->claveAlumno($alumno->getId());
            $clavesMatricula[$clave] = true;
            $rendimiento = $rendimientos->whereLoose('Alumno', $alumno->alumno)->first();
            if (!$rendimiento) {
                $rendimiento = $rendimientos->whereLoose('Alumno', $alumno->getId())->first();
            }
            $inhabilitado = $rendimiento
                ? (bool) $inhabilitados->whereLoose('rendimiento_id', $rendimiento->Rendimiento)->first()
                : false;

            $celdas = [];
            $tieneExcepcion = false;
            foreach ($evaluaciones as $idx => $evaluacion) {
                $grupo = isset($notasPorAlumno[$clave][$evaluacion['id']])
                    ? $notasPorAlumno[$clave][$evaluacion['id']]
                    : [];
                $alguna = false;
                foreach ($grupo as $filaNota) {
                    if ($filaNota['modificable']) {
                        $alguna = true;
                        break;
                    }
                }
                if ($alguna) {
                    $tieneExcepcion = true;
                    $evaluaciones[$idx]['excepciones']++;
                }
                $usada = count($grupo) ? $grupo[0] : null;
                $analisis = $this->analizarGrupoDuplicado($grupo);
                if ($analisis['omitido']) {
                    $gruposOmitidos++;
                }
                if ($analisis['se_abre']) {
                    $celdasAAbrir++;
                    $evaluaciones[$idx]['a_abrir']++;
                }
                $duplicadasEliminables += $analisis['eliminables'];
                $celdas[] = [
                    'filas' => $grupo,
                    'usada' => $usada,
                    'alguna_modificable' => $alguna,
                    'duplicadas' => count($grupo) > 1,
                    'se_abre' => $analisis['se_abre'],
                    'omitido' => $analisis['omitido'],
                ];
            }
            if ($tieneExcepcion) {
                $alumnosConExcepcion++;
            }
            $filas[] = [
                'codigo' => $alumno->getId(),
                'nombre' => encode($alumno->NombreCompleto),
                'inhabilitado' => $inhabilitado,
                'excepcion' => $tieneExcepcion,
                'celdas' => $celdas,
            ];
        }

        $fuera = [];
        foreach ($notasPorAlumno as $clave => $porFormula) {
            if (isset($clavesMatricula[$clave])) {
                continue;
            }
            $fuera[] = [
                'codigo' => $clave,
                'evaluaciones' => count($porFormula),
            ];
        }

        return [
            'evaluaciones' => $evaluaciones,
            'filas' => $filas,
            'fuera' => $fuera,
            'alumnos' => count($filas),
            'filas_modificables' => $filasModificables,
            'alumnos_con_excepcion' => $alumnosConExcepcion,
            'filas_duplicadas' => $filasDuplicadas,
            'celdas_a_abrir' => $celdasAAbrir,
            'duplicadas_eliminables' => $duplicadasEliminables,
            'grupos_omitidos' => $gruposOmitidos,
            'acta_aprobada' => $curso->acta && $curso->acta->aprobado,
        ];
    }

    /**
     * Aplica la apertura de celdas bloqueadas por duplicados vacíos.
     *
     * @param CursoProgramado $curso
     * @return array
     */
    private function aplicarAperturaCeldasBloqueadas(CursoProgramado $curso)
    {
        $hojaIds = Formula::where('curso_programado_id', $curso->CursoProgramado)
            ->where('tipo', 1)
            ->lists('id');

        $abiertas = 0;
        $eliminadas = 0;
        $omitidos = 0;

        if (!count($hojaIds)) {
            return compact('abiertas', 'eliminadas', 'omitidos');
        }

        $notas = Nota::whereIn('formula_id', $hojaIds)->orderBy('id')->get();
        $grupos = [];
        foreach ($notas as $nota) {
            $clave = $this->claveAlumno($nota->alumno) . '|' . $nota->formula_id;
            if (!isset($grupos[$clave])) {
                $grupos[$clave] = [];
            }
            $grupos[$clave][] = $nota;
        }

        DB::transaction(function () use ($grupos, &$abiertas, &$eliminadas, &$omitidos) {
            foreach ($grupos as $grupo) {
                if (count($grupo) < 2) {
                    continue;
                }

                $usada = $grupo[0];
                $extrasConNota = false;
                $extrasVacios = [];
                for ($i = 1; $i < count($grupo); $i++) {
                    if ($this->notaVacia($grupo[$i]->valor)) {
                        $extrasVacios[] = $grupo[$i];
                    } else {
                        $extrasConNota = true;
                    }
                }

                if ($extrasConNota) {
                    $omitidos++;
                    continue;
                }

                foreach ($extrasVacios as $extra) {
                    $extra->delete();
                    $eliminadas++;
                }

                if ($this->notaVacia($usada->valor) && !$this->notaMarcadaModificable($usada->modificable)) {
                    Nota::where('id', $usada->id)->update(['modificable' => 1]);
                    $abiertas++;
                }
            }
        });

        return compact('abiertas', 'eliminadas', 'omitidos');
    }

    /**
     * @param array $grupo Filas de nota del diagnóstico (orden por id)
     * @return array
     */
    private function analizarGrupoDuplicado(array $grupo)
    {
        if (count($grupo) < 2) {
            return [
                'se_abre' => false,
                'omitido' => false,
                'eliminables' => 0,
            ];
        }

        $usada = $grupo[0];
        $extrasConNota = false;
        $eliminables = 0;
        for ($i = 1; $i < count($grupo); $i++) {
            if (!empty($grupo[$i]['vacio'])) {
                $eliminables++;
            } else {
                $extrasConNota = true;
            }
        }

        if ($extrasConNota) {
            return [
                'se_abre' => false,
                'omitido' => true,
                'eliminables' => 0,
            ];
        }

        $abreUsada = !empty($usada['vacio']) && empty($usada['modificable']);

        return [
            'se_abre' => $abreUsada || $eliminables > 0,
            'omitido' => false,
            'eliminables' => $eliminables,
        ];
    }

    /**
     * @param mixed $valor
     * @return bool
     */
    private function notaMarcadaModificable($valor)
    {
        return $valor === true || $valor === 1 || $valor === '1';
    }

    /**
     * @param mixed $codigo
     * @return string
     */
    private function claveAlumno($codigo)
    {
        return trim((string) $codigo);
    }

    /**
     * 21 (o más) es el vacío que usa el ingreso de notas.
     *
     * @param mixed $valor
     * @return string
     */
    private function textoValorNota($valor)
    {
        if ($this->notaVacia($valor)) {
            return '—';
        }
        return (string) $valor;
    }

    /**
     * @param mixed $valor
     * @return bool
     */
    private function notaVacia($valor)
    {
        if ($valor === null || $valor === '') {
            return true;
        }
        return is_numeric($valor) && (float) $valor >= 21;
    }

    /**
     * El 0 es una nota válida. El vacío se guarda como 21, o como 0
     * si esa fórmula ya tiene al menos una nota ingresada.
     *
     * @param mixed $valor
     * @param bool $formulaConNotaIngresada
     * @return mixed
     */
    private function valorParaGuardar($valor, $formulaConNotaIngresada = false)
    {
        if ($this->notaVacia($valor)) {
            return $formulaConNotaIngresada ? '0' : '21';
        }
        return $valor;
    }

    /**
     * Fórmulas (columnas) con al menos una nota ingresada en el request.
     *
     * @param mixed $notas
     * @return array
     */
    private function idsFormulasConNotaIngresada($notas)
    {
        $ids = [];
        if (!is_array($notas)) {
            return $ids;
        }

        foreach ($notas as $alumnoNotas) {
            if (empty($alumnoNotas['variables']) || !is_array($alumnoNotas['variables'])) {
                continue;
            }
            foreach ($alumnoNotas['variables'] as $variable) {
                if (isset($variable['tipo']) && $variable['tipo'] == 1
                    && isset($variable['id'])
                    && !$this->notaVacia(isset($variable['valor']) ? $variable['valor'] : null)
                ) {
                    $ids[$variable['id']] = true;
                }
                if (empty($variable['detalles']) || !is_array($variable['detalles'])) {
                    continue;
                }
                foreach ($variable['detalles'] as $detalle) {
                    if (isset($detalle['id'])
                        && !$this->notaVacia(isset($detalle['valor']) ? $detalle['valor'] : null)
                    ) {
                        $ids[$detalle['id']] = true;
                    }
                }
            }
        }

        return $ids;
    }
}
