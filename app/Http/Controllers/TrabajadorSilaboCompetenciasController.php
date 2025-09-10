<?php

namespace App\Http\Controllers;

use App\Curricula;
use App\Curso;
use App\CursoProgramado;
use App\Escuela;
use App\Formula;
use App\Models\Sga\Bibliografia;
use App\Models\Sga\CompetenciaEspecifica;
use App\Models\Sga\CompetenciaGenerica;
use App\Models\Sga\Duracion;
use App\Models\Sga\RecomendacionSilabo;
use App\Models\Sga\Sumilla;
use App\Models\Sga\SumillaCapacidad;
use App\Models\Sga\SumillaProblema;
use App\Models\Sga\TipoCompetencia;
use App\Models\Sga\Unidad;
use App\Models\Sga\UnidadSemana;
use App\Models\Biblioteca\School;
use App\Models\Biblioteca\Course;
use App\PreRequisito;
use App\Silabo;
use App\Trabajador;
use App\Http\Requests\TrabajadorRequest as Request;
use PDF;

use App\Http\Requests;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class TrabajadorSilaboCompetenciasController extends Controller
{

    public function __construct()
    {
        //$this->middleware('auth:alumno, docente,admin');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador, Request $request)
    {
        $alumno = user();

        if ($request->ajax()) {

            $semestre = $request->get('semestre');
            $cursos = $trabajador->cursoprogramado($semestre)->with([
                'silaboCompetencia' => function ($a) {
                    $a->select('id', 'CursoProgramado');
                }
            ])->get();

            $cursos->map(function ($curso) use ($semestre) {
                return [
                    $curso->escuela_id = $curso->Escuela,
                    $curso->nombre_docente = encode($curso->Nombredocente),
                    $curso->nombre_escuela = $curso->escuela->nombre,
                    $curso->nombre_curso = $curso->datoscurso->Nombre,
                    $curso->curricula = $curso->Curricula,
                    $curso->curso = trim($curso->Curso),
                    $curso->datoscurso->Nombre = encode($curso->datoscurso->Nombre),
                    $curso->datoscurso->Mascara = encode($curso->datoscurso->Mascara),
                    $curso->datoscurso->nombre_equipo_especializado = encode($curso->datoscurso->nombre_equipo_especializado),

                    $curso->docente = $curso->Trabajador,
                    $curso->seccion = $curso->Seccion,
                    $curso->tienesilabo = !!$curso->silaboCompetencia
                ];
            });
            return $cursos;
        }

        return view('pages.silabo.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request, Trabajador $trabajador)
    {

        //return;

        $cursos = $trabajador->cursoprogramado(config('settings')->semestre)->with([
            'silaboCompetencia' => function ($a) {
                $a->select('id', 'CursoProgramado');
            }
        ])->get();

        $semestres = $trabajador->cursoprogramado()->select('Semestre')->orderBy('Semestre', 'desc')->distinct()->get()->lists('Semestre');

        $cursos->map(function ($curso, $key) {
            return [
                $curso->escuela_id = $curso->Escuela,
                $curso->nombre_docente = encode($curso->Nombredocente),
                $curso->nombre_escuela = $curso->escuela->nombre,
                $curso->nombre_curso = $curso->datoscurso->Nombre,
                $curso->curricula = $curso->Curricula,
                $curso->curso = trim($curso->Curso),
                $curso->datoscurso->Nombre = encode($curso->datoscurso->Nombre),
                $curso->datoscurso->Mascara = encode($curso->datoscurso->Mascara),
                $curso->datoscurso->nombre_equipo_especializado = encode($curso->datoscurso->nombre_equipo_especializado),

                $curso->docente = $curso->Trabajador,
                $curso->seccion = $curso->Seccion,
                $curso->tienesilabo = !!$curso->silaboCompetencia
            ];
        });
        return view('app.trabajador.silabo_competencias.create', compact('cursos', 'semestres', 'trabajador'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Trabajador $trabajador, Request $request)
    {
        $silabo_competencia = \App\Models\Sga\Silabo::where('CursoProgramado', $request->get('cursoprogramado'))
            ->count();
        if ($silabo_competencia >= 1) {
            return response('Ya existe un silabo guardado, pase a editarlo', 401);
        }
        $capacidades = $request->get('silabo')['capacidades'];
        $problemas = $request->get('silabo')['problemas'];
        $unidades = $request->get('silabo')['unidades'];
        $libros = $request->get('silabo')['libros'];
        $paginas = $request->get('silabo')['paginas'];

        $sumilla = Sumilla::create([
            'resumen' => $request->get('silabo')['resumen'] ?? '-',
            'competencia' => $request->get('silabo')['competencia'] ?? '-',
            'tipoCompetencia_id' => $request->get('silabo')['tipocompetencia'] ?? 1,
            'unidadCompetencia' => $request->get('silabo')['unidadcompetencia']  ?? '-'
        ]);
        foreach ($capacidades as $capacidad) {
            SumillaCapacidad::create([
                'sumilla_id' => $sumilla->id,
                'capacidad' => $capacidad['capacidad']
            ]);
        }
        foreach ($problemas as $problema) {
            SumillaProblema::create([
                'sumilla_id' => $sumilla->id,
                'problema' => $problema['problema']
            ]);
        }
        $silabo = \App\Models\Sga\Silabo::create([
            'sumilla_id' => $sumilla->id,
            'consejeria' => $request->get('silabo')['consejeria'],
            'investigacion' => $request->get('silabo')['investigacion'],
            'responsabilidad' => $request->get('silabo')['responsabilidad'],
            'CursoProgramado' => $request->get('cursoprogramado'),
            'duracion_id' => $request->get('duracion')
        ]);

        foreach ($unidades as $unidad) {
            $uni = Unidad::create([
                'indicador' => $unidad['indicador'],
                'nombreUnidad' => $unidad['nombre'],
                'numeroUnidad' => $unidad['numero'],
                'peso' => $unidad['peso'],
                'silabo_id' => $silabo->id,
                'instrumento' => $unidad['instrumento'],
                'procedimiento' => $unidad['procedimiento'],
                'evidencia' => $unidad['evidencia'],
            ]);

            foreach ($unidad['semanas'] as $semana) {
                $uni->semanas()->create([
                    'semana' => $semana['semana'],
                    'saber' => $semana['saber'],
                    'saberSer' => $semana['saberSer'],
                    'saberHacer' => $semana['saberHacer'],
                    'recurso' => $semana['recurso'],
                    'actividad' => $semana['actividad']
                ]);
            }
        }
        /*
                foreach ($unidades as $unidad) {
                    Formula::create([
                        'curso_programado_id' => $request->get('cursoprogramado'),
                        'variable' => 'UD' . $unidad['numero'],
                        'descripcion' => 'Unidad Didactica' . $unidad['numero'],
                        'peso' => $unidad['peso'],
                        'tipo' => 1,
                        'variable_id' => 0
                    ]);
                }*/
        foreach ($libros as $libro) {
            Bibliografia::create([
                'silabo_id' => $silabo->id,
                'tipoReferencia' => 'libro',
                'referencia' => $libro['referencia']
                /*'autor' => $libro['autor'],
                'titulo' => $libro['titulo'],
                'año' => $libro['anio'],
                'editorial' => $libro['editorial'],
                'pais' => $libro['pais']*/
            ]);
        }
        foreach ($paginas as $pagina) {
            Bibliografia::create([
                'silabo_id' => $silabo->id,
                'tipoReferencia' => 'paginaweb',
                'referenciaelectronica' => $pagina['referenciaelectronica']
                /*
                                'direccionPagina' => $pagina['link'],
                                'fechaConsulta' => $pagina['fecha'],
                                'nombrePagina' => $pagina['nombre']*/
            ]);
        }

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  Silabo $silabo
     * @return \Illuminate\Http\Response
     */
    public function show(Trabajador $trabajador, $cursoprogramado, Request $request)
    {
        $cursoprogramado = CursoProgramado::findOrFail($cursoprogramado);
        //Igualar escuela, curricula, y curso para sacar datos del curso sale del cursoprogramado

        $duracion = Duracion::where('semestre', $cursoprogramado->Semestre)->first();
        $formulas = Formula::where('curso_programado_id', $cursoprogramado->CursoProgramado)->where('variable_id', 0)->get();
        $formulas->map(function ($formula) {
            $formula->detalle = Formula::where('variable_id', $formula->id)->where('tipo', 1)->get();
            return $formula;
        });

        if ($request->has('download')) {
            //   return view('app.trabajador.silabo_competencias.print', compact('trabajador', 'cursoprogramado', 'duracion', 'formulas'));
            return PDF::loadView('app.trabajador.silabo_competencias.print', compact('trabajador', 'cursoprogramado', 'duracion', 'formulas'))
                ->setOption('enable-javascript', true)
                ->setOption('javascript-delay', 2500)
                ->setPaper('A4')
                ->setOption('no-stop-slow-scripts', true)
                ->download('Silabo ' . encode($trabajador->NombreCompleto) . ' - ' . $cursoprogramado->datoscurso->Nombre . '.pdf');
        }
        if ($request->has('pdf')) {
            //   return view('app.trabajador.silabo_competencias.print', compact('trabajador', 'cursoprogramado', 'duracion', 'formulas'));
            return PDF::loadView('app.trabajador.silabo_competencias.print', compact('trabajador', 'cursoprogramado', 'duracion', 'formulas'))
                ->setOption('enable-javascript', true)
                ->setOption('javascript-delay', 2500)
                ->setPaper('A4')
                ->setOption('no-stop-slow-scripts', true)
                ->stream('Silabo ' . encode($trabajador->NombreCompleto) . ' - ' . $cursoprogramado->datoscurso->Nombre . '.pdf');
        }
        return view('app.trabajador.silabo_competencias.reporte', compact('trabajador', 'cursoprogramado', 'duracion', 'formulas'));
    }
    public function show2($cursoprogramado, Request $request)
    {
        $cursoprogramado = CursoProgramado::findOrFail($cursoprogramado);
        //Igualar escuela, curricula, y curso para sacar datos del curso sale del cursoprogramado

        $duracion = Duracion::where('semestre', $cursoprogramado->Semestre)->first();
        $formulas = Formula::where('curso_programado_id', $cursoprogramado->CursoProgramado)->where('variable_id', 0)->get();
        $formulas->map(function ($formula) {
            $formula->detalle = Formula::where('variable_id', $formula->id)->where('tipo', 1)->get();
            return $formula;
        });
        $trabajador = $cursoprogramado->trabajadorteoria;

        //   return view('app.trabajador.silabo_competencias.print', compact('trabajador', 'cursoprogramado', 'duracion', 'formulas'));
        return PDF::loadView('app.trabajador.silabo_competencias.print', compact('trabajador', 'cursoprogramado', 'duracion', 'formulas'))
            ->setOption('enable-javascript', true)
            ->setOption('javascript-delay', 2500)
            ->setPaper('A4')
            ->setOption('no-stop-slow-scripts', true)
            ->download('Silabo ' . encode($trabajador->NombreCompleto) . ' - ' . $cursoprogramado->datoscurso->Nombre . '.pdf');

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Silabo $silabo
     * @return \Illuminate\Http\Response
     */
    public function edit(Trabajador $trabajador, $cursoprogramado)
    {
        if (!config('settings')->permitir_llenado_docente && !user()->administrador()){
            abort(403, 'No disponible');
        }
        
        $cursoprogramado = CursoProgramado::findOrFail($cursoprogramado);
        $cursoprogramado->resumen = $cursoprogramado->datoscurso->resumen;
        $tiene_unidades = false;
        if ($cursoprogramado->datoscurso->unidadescompetencias) {
            $tiene_unidades = true;
            if ($cursoprogramado->datoscurso->unidadescompetencias->competencia_type == 'App\Models\Sga\CompetenciaGenerica') {
                $cursoprogramado->tipocompetencia = '1';
                $competencia = CompetenciaGenerica::findOrFail($cursoprogramado->datoscurso->unidadescompetencias->competencia_id);
                $cursoprogramado->competencia = $competencia->descripcion;
            } else {
                $cursoprogramado->tipocompetencia = '2';
                $competencia = CompetenciaEspecifica::findOrFail($cursoprogramado->datoscurso->unidadescompetencias->competencia_id);
                $cursoprogramado->competencia = $competencia->descripcion;
            }
        }

        $cursoprogramado->unidadcompetencia = $cursoprogramado->datoscurso->unidadescompetencias ? $cursoprogramado->datoscurso->unidadescompetencias->descripcion : '';

        $cursoprogramado2 = $this->convierteModeloAObjeto($cursoprogramado->toArray());


        $cursoprogramado->capacidades = $cursoprogramado->datoscurso->capacidades;
        $cursoprogramado->capacidades->map(function ($capacidad) {
            $capacidad->capacidad = encode($capacidad->nombre);
            return $capacidad;
        });
        $cursoprogramado->problemas = $cursoprogramado->datoscurso->problemas;
        $cursoprogramado->problemas->map(function ($problema) {
            $problema->problema = encode($problema->descripcion);
            $problema->descripcion = encode($problema->descripcion);
            return $problema;
        });
        $cursoprogramado->unidades = $cursoprogramado->datoscurso->capacidades;
        $cursoprogramado->unidades->map(function ($unidad) {
            $unidad->nombre = encode($unidad->nombre);
            $unidad->semanas = [];
            $unidad->unidad = '';
            $unidad->numero = '';
            $unidad->indicador = '';
            $unidad->procedimiento = '';
            $unidad->instrumento = '';
            $unidad->evidencia = '';
            $unidad->peso = '1';
            return $unidad;
        });

        $duracion = Duracion::where('Semestre', $cursoprogramado->Semestre)->first();
        $tipocompetencia = TipoCompetencia::all();

        $cursoprogramado2['capacidades'] = $cursoprogramado->capacidades;
        $cursoprogramado2['problemas'] = $cursoprogramado->problemas;
        $cursoprogramado2['unidades'] = $cursoprogramado->unidades;
        $cursoprogramado2['libros'] = [];
        $cursoprogramado2['paginas'] = [];
        $cursoprogramado2['consejeria'] = '';
        $cursoprogramado2['investigacion'] = '';
        $cursoprogramado2['responsabilidad'] = '';

        $curricula = Curricula::where('Escuela', $cursoprogramado->Escuela)->where('Curricula', $cursoprogramado->Curricula)->first();

        // Fetch books from School model
        $schoolBooks = School::where('school_id', (int) $cursoprogramado->Escuela)->get();
        
        // Fetch books from Course model  
        $courseBooks = Course::where('school_id', (int) $cursoprogramado->Escuela)
                            ->where('course_id', trim($cursoprogramado->Curso))
                            ->get();

        return view('app.trabajador.silabo_competencias.index', compact(
            'cursoprogramado',
            'cursoprogramado2',
            'trabajador',
            'duracion',
            'tipocompetencia',
            'curricula',
            'tiene_unidades',
            'schoolBooks',
            'courseBooks'
        )
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Silabo $silabo
     * @return \Illuminate\Http\Response
     */
    public function update(Trabajador $trabajador, $cursoprogramado, Request $request)
    {
        /* $this->validate($request, [
             'silabo.resumen' => 'required',
             'silabo.competencia' => 'required',
             'silabo.tipoCompetencia' => 'required',
             'silabo.unidadcompetencia' => 'required',
             'silabo.capacidades' => 'required',
             'silabo.problemas' => 'required',
             'silabo.libros' => 'required',
             'silabo.paginas' => 'required',
             'silabo.consejeria' => 'required',
             'silabo.investigacion' => 'required',
             'silabo.responsabilidad' => 'required',
             'silabo.unidades' => 'required',
         ]);*/

        $capacidades = $request->get('silabo')['capacidades'];
        $problemas = $request->get('silabo')['problemas'];
        $unidades = $request->get('silabo')['unidades'];
        $libros = $request->get('silabo')['libros'];
        $paginas = $request->get('silabo')['paginas'];
        $unidades_eliminadas = $request->get('unidades_eliminadas');
        $semanas_eliminadas = $request->get('semanas_eliminadas');

        foreach ($unidades_eliminadas as $eliminada) {
            $unidad = Unidad::findOrFail($eliminada['id']);
            $unidad->semanas()->delete();
            $unidad->delete();
        }
        foreach ($semanas_eliminadas as $eliminada) {
            $semana = UnidadSemana::findOrFail($eliminada['id']);
            $semana->delete();
        }

        $sumilla = Sumilla::findOrFail($request->get('silabo')['sumilla_id']);

        $sumilla->update([
            'resumen' => $request->get('silabo')['resumen'],
            'competencia' => $request->get('silabo')['competencia'],
            'tipoCompetencia_id' => $request->get('silabo')['tipoCompetencia'],
            'unidadCompetencia' => $request->get('silabo')['unidadcompetencia']
        ]);

        $sumilla->sumilla_capacidades()->delete();
        foreach ($capacidades as $capacidad) {
            $sumilla->sumilla_capacidades()->create([
                'capacidad' => $capacidad['capacidad']
            ]);
        }
        $sumilla->sumilla_problemas()->delete();
        foreach ($problemas as $problema) {
            $sumilla->sumilla_problemas()->create([
                'problema' => $problema['problema']
            ]);
        }

        $silabo = \App\Models\Sga\Silabo::findOrFail($request->get('silabo')['id']);
        $silabo->update([
            'sumilla_id' => $sumilla->id,
            'consejeria' => $request->get('silabo')['consejeria'],
            'investigacion' => $request->get('silabo')['investigacion'],
            'responsabilidad' => $request->get('silabo')['responsabilidad'],
            'duracion_id' => $request->get('duracion')
        ]);

        foreach ($unidades as $unidad) {
            if (isset($unidad['id'])) {
                $uni = $silabo->unidades()->where('id', $unidad['id'])->firstOrFail();

                $uni->update([
                    'indicador' => $unidad['indicador'],
                    'nombreUnidad' => $unidad['nombreUnidad'],
                    'numeroUnidad' => $unidad['numero'],
                    'peso' => $unidad['peso'],
                    'silabo_id' => $silabo->id,
                    'instrumento' => $unidad['instrumento'],
                    'procedimiento' => $unidad['procedimiento'],
                    'evidencia' => $unidad['evidencia'],
                ]);
                $uni->semanas()->delete();
                foreach ($unidad['semanas'] as $semana) {
                    $uni->semanas()->create([
                        'semana' => $semana['semana'],
                        'saber' => $semana['saber'],
                        'saberSer' => $semana['saberSer'],
                        'saberHacer' => $semana['saberHacer'],
                        'recurso' => $semana['recurso'],
                        'actividad' => $semana['actividad']
                    ]);
                }

                if (!$unidad['nombre']) {
                    $uni->semanas()->delete();
                    $uni->delete();
                }
            } else {

                $uni = Unidad::create([
                    'indicador' => $unidad['indicador'],
                    'nombreUnidad' => $unidad['nombreUnidad'],
                    'numeroUnidad' => $unidad['numero'],
                    'peso' => $unidad['peso'],
                    'silabo_id' => $silabo->id,
                    'instrumento' => $unidad['instrumento'],
                    'procedimiento' => $unidad['procedimiento'],
                    'evidencia' => $unidad['evidencia'],
                ]);

                foreach ($unidad['semanas'] as $semana) {
                    $uni->semanas()->create([
                        'semana' => $semana['semana'],
                        'saber' => $semana['saber'],
                        'saberSer' => $semana['saberSer'],
                        'saberHacer' => $semana['saberHacer'],
                        'recurso' => $semana['recurso'],
                        'actividad' => $semana['actividad']
                    ]);
                }
            }
        }

        $silabo->libros()->delete();
        foreach ($libros as $libro) {
            $silabo->bibliografias()->create([
                'tipoReferencia' => 'libro',
                'referencia' => $libro['referencia']
                /*'autor' => $libro['autor'],
                'titulo' => $libro['titulo'],
                'año' => $libro['anio'],
                'editorial' => $libro['editorial'],
                'pais' => $libro['pais']*/
            ]);
        }
        $silabo->paginas()->delete();
        foreach ($paginas as $pagina) {
            $silabo->bibliografias()->create([
                'tipoReferencia' => 'paginaweb',
                'referenciaelectronica' => $pagina['referenciaelectronica']
                /*
                                'direccionPagina' => $pagina['link'],
                                'fechaConsulta' => $pagina['fecha'],
                                'nombrePagina' => $pagina['nombre']*/
            ]);
        }


        //return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Silabo $silabo
     * @return \Illuminate\Http\Response
     */
    public function destroy(Trabajador $trabajador, $cursoprogramado, Request $request)
    {
        $silabo = \App\Models\Sga\Silabo::where('CursoProgramado', $cursoprogramado)->first();
        $formula = Formula::where('curso_programado_id', $cursoprogramado)->delete();


        $sumilla_id = $silabo->sumilla->id;

        $silabo->sumilla->sumilla_problemas()->delete();
        $silabo->sumilla->sumilla_capacidades()->delete();
        if ($silabo->unidades) {
            foreach ($silabo->unidades as $unidad) {
                $unidad->semanas()->delete();
                $unidad->delete();
            }
        }

        $silabo->libros()->delete();
        $silabo->paginas()->delete();
        $silabo->delete();
        $sumilla = Sumilla::findOrFail($sumilla_id);
        $sumilla->delete();
    }

    public function mostrarSilabo(Trabajador $trabajador, $cursoprogramado, Request $request)
    {
        $cursoprogramado = CursoProgramado::findOrFail($cursoprogramado);
        $duracion = Duracion::where('Semestre', $cursoprogramado->Semestre)->first();
        $tipocompetencia = TipoCompetencia::all();

        $curricula = Curricula::where('Escuela', $cursoprogramado->Escuela)->where('Curricula', $cursoprogramado->Curricula)->first();

        // Fetch books from School model
        $schoolBooks = School::where('school_id', (int) $cursoprogramado->Escuela)->get();
        
        // Fetch books from Course model  
        $courseBooks = Course::where('school_id', (int) $cursoprogramado->Escuela)
                            ->where('course_id', trim($cursoprogramado->Curso))
                            ->get();

        return view('app.trabajador.silabo_competencias.edit', compact(
            'cursoprogramado',
            'trabajador',
            'duracion',
            'tipocompetencia',
            'curricula',
            'schoolBooks',
            'courseBooks'
        )
        );
    }

    public function mandarSilabo(Trabajador $trabajador, $cursoprogramado, Request $request)
    {
        $silabo = \App\Models\Sga\Silabo::where('CursoProgramado', $cursoprogramado)->first();
        $silabo->consejeria = $silabo->consejeria;
        $silabo->investigacion = $silabo->investigacion;
        $silabo->responsabilidad = $silabo->responsabilidad;
        $silabo->resumen = $silabo->sumilla->resumen;
        $silabo->sumilla_id = $silabo->sumilla->id;
        $silabo->tipoCompetencia = $silabo->sumilla->tipoCompetencia_id;
        $silabo->competencia = $silabo->sumilla->competencia;
        $silabo->unidadcompetencia = $silabo->sumilla->unidadCompetencia;

        $silabo->capacidades = collect([]);

        foreach ($silabo->sumilla->sumilla_capacidades as $capacidad) {
            $capacidad->capacidad = $capacidad->capacidad;
            $silabo->capacidades->push($capacidad);
        }

        $silabo->problemas = collect([]);

        foreach ($silabo->sumilla->sumilla_problemas as $problema) {
            $problema->problema = $problema->problema;
            $silabo->problemas->push($problema);
        }

        $silabo->load('unidades.semanas', 'libros', 'paginas');

        $silabo->unidades->map(function ($unidad) {
            $unidad->indicador = $unidad->indicador;
            $unidad->nombreUnidad = $unidad->nombreUnidad;
            $unidad->instrumento = $unidad->instrumento;
            $unidad->procedimiento = $unidad->procedimiento;
            $unidad->evidencia = $unidad->evidencia;
            $unidad->semanas->map(function ($semana) {
                $semana->saberSer = $semana->saberSer;
                $semana->saber = $semana->saber;
                $semana->saberHacer = $semana->saberHacer;
                $semana->actividad = $semana->actividad;
                $semana->recurso = $semana->recurso;
                return $semana;
            });
            return $unidad;
        });

        $silabo->libros->map(function ($libro) {
            $libro->tipoReferencia = $libro->tipoReferencia;
            $libro->referencia = $libro->referencia;
            return $libro;
        });

        $silabo->paginas->map(function ($pagina) {
            $pagina->tipoReferencia = $pagina->tipoReferencia;
            $pagina->referencia = $pagina->referencia;
            return $pagina;
        });

        /*$silabo->unidades->map(function ($unidad){
           $unidad->nombre=$unidad->nombreUnidad;
           return $unidad;
        });
        */
        return [
            'silabo' => $silabo,
        ];
    }

    public function recomendacion(Trabajador $trabajador, $cursoprogramado, Request $request)
    {
        RecomendacionSilabo::where('CursoProgramado', $cursoprogramado)->delete();
        RecomendacionSilabo::create([
            'problema' => decode($request->get('problema')), //Se debe de sacar la decodificación cuando se usa en el local para que sirva, en la nube se guardará con decodoficación
            'solucion' => decode($request->get('solucion')),
            'CursoProgramado' => $cursoprogramado,
            'usuario_id' => user()->getId(),
            'usuario_type' => get_class(user())
        ]);
    }
}
