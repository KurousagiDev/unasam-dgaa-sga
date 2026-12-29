<?php

namespace App\Http\Controllers;

use App\Acta;
use App\ActaValidacionAutorizacion;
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
    use App\Traits\AsignaVariables;

    /**
     * Create a new controller instance.
     *
     */

    public function __construct()
    {
        if (guard() == 'admin') {
            $this->middleware('auth:admin');
        } else {
            $this->middleware('auth:docente');
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->restringirListado();

        $semestre = $this->semestreDesdeRequest($request);
        $filtro = $this->filtroDesdeRequest($request);
        $cursos_programados = CursoProgramado::programados($semestre)->get();
        $idsValidados = Acta::where('semestre', $semestre)
            ->where('aprobado', 1)
            ->pluck('curso_programado_id')
            ->unique()
            ->values();
        $mapaValidados = array_flip($idsValidados->toArray());

        $total = $cursos_programados->count();
        $validados = 0;
        foreach ($cursos_programados as $curso) {
            if (isset($mapaValidados[$curso->CursoProgramado])) {
                $validados++;
            }
        }

        $cursos_programados = $cursos_programados->filter(function ($curso) use ($filtro, $mapaValidados) {
            $validado = isset($mapaValidados[$curso->CursoProgramado]);
            if ($filtro === 'validados') {
                return $validado;
            }
            if ($filtro === 'pendientes') {
                return !$validado;
            }
            return true;
        })->values();

        $actasPorCurso = $this->actasPreferidasPorCurso($semestre, $cursos_programados->pluck('CursoProgramado'));
        $trabajadorIds = $cursos_programados->pluck('TrabajadorTeoria')->toArray();
        $docentes = empty($trabajadorIds)
            ? collect([])
            : Trabajador::select('NombreCompleto', 'Trabajador', 'DepartamentoAcademico')
                ->whereIn('Trabajador', $trabajadorIds)
                ->with('departamento')
                ->get();
        $cursos_programados->map(function ($curso) use ($docentes, $actasPorCurso) {
            $curso->nombre = encode($curso->nombre);
            $curso->nombre_escuela = encode($curso->nombre_escuela);
            $docente = $docentes->whereLoose('Trabajador', $curso->TrabajadorTeoria)->first();
            $curso->docente = encode($docente ? $docente->NombreCompleto : '--');
            $curso->departamento_academico = $docente ? ($docente->departamento ? $docente->departamento->nombre : '-') : '--';
            $curso->acta = isset($actasPorCurso[$curso->CursoProgramado]) ? $actasPorCurso[$curso->CursoProgramado] : null;
            return $curso;
        });
        return response([
            'cursos' => $cursos_programados,
            'filtro' => $filtro,
            'totales' => [
                'todos' => $total,
                'validados' => $validados,
                'pendientes' => $total - $validados
            ]
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $this->restringirListado();

        $semestre = $this->semestreDesdeRequest($request);

        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();
        return view('app.actas.create', compact('semestres', 'semestre'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->restringirApertura();

        $semestre = $this->semestreDesdeRequest($request);
        $existentes = array_flip(Acta::where('semestre', $semestre)->pluck('curso_programado_id')->toArray());
        $programados = CursoProgramado::where('Semestre', $semestre)
            ->select('CursoProgramado as curso_programado_id', 'Semestre as semestre')
            ->distinct('CursoProgramado')
            ->get()
            ->toArray();

        $cursos = [];
        $ahora = Carbon::now()->toDateTimeString();
        foreach ($programados as $curso) {
            if (!isset($existentes[$curso['curso_programado_id']])) {
                $curso['created_at'] = $ahora;
                $curso['updated_at'] = $ahora;
                $cursos[] = $curso;
            }
        }

        if ($semestre == config('settings')->semestre) {
            Configuracion::activo()->update(['actas' => 1]);
        }

        if (!empty($cursos)) {
            Acta::insert($cursos);
        }

        return redirect('/actas/create?semestre=' . urlencode($semestre));
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($curso_programado)
    {
        $curso_programado = CursoProgramado::findOrFail($curso_programado);
        $matriculas = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_show ?', [$curso_programado->CursoProgramado]);
        $matriculas = $this->convierteConsultaAObjeto($matriculas);
        return PDF::loadView('app.actas.show', compact('curso_programado', 'matriculas'))
            ->stream('Acta - ' . $curso_programado->datoscurso->Nombre . '.pdf');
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
        
        if (guard() == 'docente') {
            if (date('Y-m-d') > '2025-03-03') {
                //return response(['message' => 'Proceso de validación finalizada'], 403);
            }

            if ($curso_programado->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
         //   return abort(403, 'No puede acceder, periodo de validación de actas finalizado');

            if (!ActaValidacionAutorizacion::permiteValidacionDocente($curso_programado->CursoProgramado, $curso_programado->Semestre)) {
                return abort(403, 'No puede acceder, periodo de validación de actas finalizado');
            }
        }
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
        if (user()->administrador()) {
          // dd($notas);
        }
        return view('app.actas.edit', compact('notas', 'curso', 'escuela', 'curso_programado', 'variables', 'trabajador'));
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

        $curso_programado = CursoProgramado::findOrFail($curso);
        if (guard() == 'docente') {
            if (date('Y-m-d') > '2025-03-03') {
               // return response(['message' => 'Proceso de validación finalizada'], 403);
            }
            if (!ActaValidacionAutorizacion::permiteValidacionDocente($curso_programado->CursoProgramado, $curso_programado->Semestre)) {
                return abort(403, 'No puede acceder, periodo de validación de actas finalizado');
            }
            if ($curso_programado->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }
        if (!user()->administrador()) {
            if ($curso_programado->acta) {
                if ($curso_programado->acta->aprobado) {
                    return response(['No puede modificar esta acta'], 403);
                }
                if ($curso_programado->acta->imprimir) {
                    return response(['Acta impresa'], 403);
                }
            }
        }
        if (guard() == 'admin') {
            if (!user()->administrador()) {
                return response('No puede validar', 403);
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
        DB::transaction(function () use ($curso_programado, $request, $notas, $variables, $escuela) {


            $curso = Curso::where([
                'Escuela' => $curso_programado->Escuela,
                'Curso' => $curso_programado->Curso,
                'Curricula' => $curso_programado->Curricula
            ])->firstOrFail();
            $trabajador = Trabajador::where('Trabajador', $curso_programado->Trabajador)->first();

            // $curso = CursoProgramado::findOrFail($curso);
            $rendimientos = $curso_programado->joinRendimientos()->select('Rendimiento.Rendimiento')->distinct()
                ->where('CursoProgramado.CursoProgramado', $curso_programado->CursoProgramado)->where('Rendimiento.TipoAprobado', 'M')->pluck('Rendimiento');
            $rendimientos = Rendimiento::whereIn('Rendimiento', $rendimientos)->get();


            $codigo = $curso_programado->Semestre . '-' . sprintf('%09d', $curso_programado->CursoProgramado) . '-' . Carbon::now()->timestamp;
            //$curso_programado->acta->detalles()->delete();

            $curso_programado->acta()->delete();
            $acta = $curso_programado->acta()->create([
                'aprobado' => '1',
                'correcto' => '1',
                'imprimir' => '0',
                'semestre' => $curso_programado->Semestre,
                'curso_programado_id' => $curso_programado->CursoProgramado,
                'usuario_aprueba' => user()->getName(),
                //'usuario_aprueba' => 'Autocorregido por el sistema',
                'codigo' => $codigo
            ]);

            DB::connection('sqlsrv')->table('audit.actas_validadas')->insert([
                'curso_programado_id' => $curso_programado->CursoProgramado,
                'user_id' => user()->getId(),
                'user_type' => get_class(user()),
                'fecha' => Carbon::now()->toDateTimeString(),
                'accion' => 'validada',
                'device' => request()->cookie('laravel_device_new') ?: 'Not set Acta',
                'ip' => request()->ip(),
            ]);

            foreach (array_collapse($request->get('notas')) as $alumno) {
                $alumno['promedio_final'] = $alumno['promedio_final'] === '' ? 21 : $alumno['promedio_final'];
                $alumno['promedio_sustituido'] = isset($alumno['promedio_sustituido']) ? ($alumno['promedio_sustituido'] === '--' || $alumno['promedio_sustituido'] === '' ? 21 : $alumno['promedio_sustituido']) : 21;
                $alumno['aplazado'] = isset($alumno['aplazado']) ? ($alumno['aplazado'] === '--' || $alumno['aplazado'] === '' ? 21 : $alumno['aplazado']) : 21;
                $alumno['promedio_calculado_final'] = isset($alumno['promedio_calculado_final']) ? ($alumno['promedio_calculado_final'] === '--' || $alumno['promedio_calculado_final'] === '' ? 21 : $alumno['promedio_calculado_final']) : 21;

                $acta->detalles()->create($alumno);
            }

            foreach ($acta->detalles as $nota) {
                $rendimiento = $rendimientos->whereLoose('Alumno', $nota->alumno)->first();
                $nota_antes = $nota->aplazado > 20 || $nota->aplazado < 0 ? $nota->promedio_calculado_final : ($nota->promedio_sustituido > 20 || $nota->promedio_sustituido < 0 ? $nota->promedio_final : $nota->promedio_sustituido);
                $aplazado = $nota->aplazado > 20 || $nota->aplazado < 0 ? 'NP' : $nota->aplazado;
                $promedio = $nota->promedio_calculado_final;
                $es_aplazado = $nota->aplazado > 20 || $nota->aplazado < 0 ? '0' : '1';
                if ($aplazado != 'NP') {
                    if ($nota_antes < 8) {
                        $promedio = $nota_antes;
                        $aplazado = 'NP';
                        $es_aplazado = '0';
                    }
                }

                $rendimiento->update([
                    'Promedio' => $promedio,
                    'PromedioAntes' => $nota_antes,
                    'Aplazado' => $aplazado,
                    'EsAplazado' => $es_aplazado,
                    'Observaciones' => 'EXT'
                ]);
            }


            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->setOption('enable-javascript', true);
            //    sad$pdf->setOption('javascript-delay', 2000);
            $pdf->setOption('no-stop-slow-scripts', true);

            $pdf->loadView('pages.nota.show2', compact('notas', 'curso', 'escuela', 'curso_programado', 'variables', 'trabajador'))->setPaper('a4')->setOrientation('landscape');
            $pdf->save('res/actas/' . $codigo . '.pdf', true);
        });

        if (guard() == 'docente') {
            ActaValidacionAutorizacion::consumir(
                $curso_programado->CursoProgramado,
                $curso_programado->Semestre
            );
        }

        return response(['message' => 'Finalizado', 200]);
    }

    public function getNotas($alumnos, $variables, $notas_bd, $curso = '')
    {
        $notas = [];
        $aplazados = Aplazado::where('curso_programado_id', $curso->CursoProgramado)->get();

        foreach ($alumnos as $key => $alumno) {
            $nota = [];
            $nota['alumno'] = $alumno->getId();
            $nota['nombre_alumno'] = $alumno->NombreCompleto;
            $nota['variables'] = [];

            if ($curso) {
                //$aplazado = Aplazado::where('alumno', $alumno->getId())->where('curso_programado_id', $curso->CursoProgramado)->first();
                $aplazado = $aplazados->whereLoose('alumno', $alumno->getId())->first();

                $nota['sustitutorio'] = $aplazado ? $aplazado->sustitutorio : '--';
                $nota['nota_id'] = $aplazado ? $aplazado->nota_id : '0';
                $nota['variable_sustituida'] = $aplazado ? $aplazado->variable : '--';
                $nota['aplazado'] = $aplazado ? $aplazado->aplazado : '--';
              //  $nota['aplazado'] = $aplazado ? '--' : '--'; // En nivelacion
                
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
        $this->restringirApertura();

        if (user()->administrador()) {
            DB::connection('sqlsrv')->table('audit.actas_validadas')->insert([
                'curso_programado_id' => $id,
                'user_id' => user()->getId(),
                'user_type' => get_class(user()),
                'fecha' => Carbon::now()->toDateTimeString(),
                'accion' => 'eliminada',
                'device' => request()->cookie('laravel_device_new') ?: 'Not set Acta',
                'ip' => request()->ip(),
            ]);
            $acta = Acta::findOrFail($id);
            $acta->detalles()->delete();
            $acta->delete();
        }
    }


    /*
     * Correcciones
     */

    public function corregir(Request $request, $curso)
    {


        $curso = CursoProgramado::findOrFail($curso);
        $rendimientos = $curso->joinRendimientos()->select('Rendimiento.Rendimiento')->distinct()->where('Rendimiento.TipoAprobado', 'M')->where('CursoProgramado.CursoProgramado', $curso->CursoProgramado)->pluck('Rendimiento');
        $rendimientos = Rendimiento::whereIn('Rendimiento', $rendimientos)->get();
        /*if ($curso->acta) {
            if ($curso->acta->imprimir) {
                return response(['No puede modificar esta acta'], 403);
            }
        }*/

        $codigo = $curso->Semestre . '-' . sprintf('%09d', $curso->CursoProgramado) . '-' . Carbon::now()->timestamp;
        $curso->acta()->update([
            'correcto' => '1',
            'codigo' => $codigo,
            'usuario_aprueba' => user()->getName()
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

    private function semestreDesdeRequest(Request $request)
    {
        $semestre = trim((string) $request->get('semestre', ''));

        return $semestre !== '' ? $semestre : config('settings')->semestre;
    }

    private function filtroDesdeRequest(Request $request)
    {
        $filtro = trim((string) $request->get('filtro', 'pendientes'));

        return in_array($filtro, ['todos', 'validados', 'pendientes']) ? $filtro : 'pendientes';
    }

    private function restringirListado()
    {
        if (!user() || guard() != 'admin') {
            abort(403, 'No puede acceder al listado de actas');
        }
    }

    private function restringirApertura()
    {
        if (!user() || !user()->administrador()) {
            abort(403, 'No puede aperturar ni eliminar actas');
        }
    }

    private function actasPreferidasPorCurso($semestre, $cursoIds)
    {
        $actasPorCurso = [];
        if ($cursoIds->isEmpty()) {
            return $actasPorCurso;
        }

        $actas = Acta::where('semestre', $semestre)
            ->whereIn('curso_programado_id', $cursoIds->toArray())
            ->orderBy('id')
            ->get();

        foreach ($actas as $acta) {
            $actual = isset($actasPorCurso[$acta->curso_programado_id]) ? $actasPorCurso[$acta->curso_programado_id] : null;
            if (!$actual || $acta->aprobado || !$actual->aprobado) {
                $actasPorCurso[$acta->curso_programado_id] = $acta;
            }
        }

        return $actasPorCurso;
    }
}
