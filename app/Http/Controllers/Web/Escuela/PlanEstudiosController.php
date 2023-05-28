<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Ciclo;
use App\Curricula;
use App\Curso;
use App\Escuela;
use App\Grado;
use App\Models\Sga\AreaDesempenio;
use App\Models\Sga\CompetenciaEspecifica;
use App\Models\Sga\CompetenciaGenerica;
use App\Models\Sga\ControlDocumento;
use App\Models\Sga\CursoAreaFormativa;
use App\Models\Sga\Equipamiento;
use App\Models\Sga\EvaluacionCoherencia;
use App\Models\Sga\Infraestructura;
use App\Models\Sga\Mision;
use App\Models\Sga\Mobiliario;
use App\Models\Sga\ObservacionCalidad;
use App\Models\Sga\PlanCapacidad;
use App\Models\Sga\PlanDocentes;
use App\Models\Sga\PlanEstudio;
use App\Models\Sga\PlanProblema;
use App\Models\Sga\TipoAmbiente;
use App\Models\Sga\UnidadCompetencia;
use App\Models\Sga\Vision;
use App\Trabajador;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use PDF;

class PlanEstudiosController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {

     //   return abort(403, 'No se puede modificar');
        $curricula = Curricula::where('Escuela', $escuela->escuela_id)->orderBy('Curricula', 'Desc')->firstOrFail();

        $plan = PlanEstudio::where('escuela_id', $escuela->id)->get();
        $cursos = $escuela->cursos()->where('Curricula', $curricula->Curricula)->get();

        return view('app.escuela.plan_estudios.create', compact('escuela', 'cursos', 'plan'));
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
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Escuela $escuela, PlanEstudio $plan, Request $request)
    {
        return false;
        $plan = PlanEstudio::findOrFail($request->get('plan')['id']);
        $curricula = Curricula::where('Escuela', $escuela->escuela_id)->where('actualizacion', 1)->orderBy('Curricula', 'Desc')->firstOrFail();

        $plan->update([
            'justificacion' => $request->get('plan')['justificacion'],
            'fundamentacion_carrera' => $request->get('plan')['fundamentacion_carrera'],
            'denominacion' => $request->get('plan')['denominacion'],
            'codigo' => $request->get('plan')['codigo'],
            'requisitos_ingreso' => $request->get('plan')['requisitos_ingreso'],
            'requisitos_bachiller' => $request->get('plan')['requisitos_bachiller'],
            'requisitos_titulo' => $request->get('plan')['requisitos_titulo'],
            'resolucion_aprobacion' => $request->get('plan')['resolucion_aprobacion'],
            'lineamientos_metodologicos' => $request->get('plan')['lineamientos_metodologicos'],
            'vinculo_ense_apren' => $request->get('plan')['vinculo_ense_apren'],
            'practicas_pre' => $request->get('plan')['practicas_pre'],
            'vinculo_formativo' => $request->get('plan')['vinculo_formativo'],
            'eval_fin_carrera' => $request->get('plan')['eval_fin_carrera'],
            'requisitos_egreso' => $request->get('plan')['requisitos_egreso'],
            'creacion' => $request->get('plan')['creacion'],
            'porcentaje' => $request->get('plan')['porcentaje']
        ]);

        if ($request->get('plan')['resoluciones']) {
            $plan->resoluciones()->delete();
            foreach ($request->get('plan')['resoluciones'] as $resolucion) {
                $plan->resoluciones()->create([
                    'descripcion' => decode($resolucion['descripcion'])
                ]);
            }
        } else {
            foreach ($request->get('plan')['resoluciones'] as $resolucion) {
                $plan->resoluciones()->create([
                    'descripcion' => decode($resolucion['descripcion'])
                ]);
            }
        };
        if ($request->get('plan')['competenciasacademicas']) {
            $plan->competenciasacademicas()->delete();
            foreach ($request->get('plan')['competenciasacademicas'] as $competenciaacademica) {
                $plan->competenciasacademicas()->create([
                    'descripcion' => decode($competenciaacademica['descripcion']),
                ]);
            }
        } else {
            foreach ($request->get('plan')['competenciasacademicas'] as $competenciaacademica) {
                $plan->competenciasacademicas()->create([
                    'descripcion' => decode($competenciaacademica['descripcion']),
                ]);
            }
        };
        if ($request->get('plan')['controlcambios']) {
            $plan->controlcambios()->delete();
            foreach ($request->get('plan')['controlcambios'] as $controlcambio) {
                $plan->controlcambios()->create([
                    'version' => decode($controlcambio['version']),
                    'aprobo' => decode($controlcambio['aprobo']),
                    'fecha_aprobacion' => $controlcambio['fecha_aprobacion'],
                    'descripcion' => decode($controlcambio['descripcion']),
                    'instrumento' => decode($controlcambio['instrumento'])
                ]);
            }
        } else {
            foreach ($request->get('plan')['controlcambios'] as $controlcambio) {
                $plan->controlcambios()->create([
                    'version' => decode($controlcambio['version']),
                    'aprobo' => decode($controlcambio['aprobo']),
                    'fecha_aprobacion' => $controlcambio['fecha_aprobacion'],
                    'descripcion' => decode($controlcambio['descripcion']),
                    'instrumentos' => decode($controlcambio['instrumento'])
                ]);
            }
        };
        if ($request->get('plan')['baseslegales']) {
            $plan->baseslegales()->delete();
            foreach ($request->get('plan')['baseslegales'] as $base) {
                $plan->baseslegales()->create([
                    'nombre' => decode($base['nombre'])
                ]);
            }
        } else {
            foreach ($request->get('plan')['baseslegales'] as $base) {
                $plan->baseslegales()->create([
                    'nombre' => decode($base['nombre'])
                ]);
            }
        }

        $plan->objetivos()->delete();
        foreach ($request->get('plan')['objetivos'] as $objetivo) {
            $plan->objetivos()->create([
                'descripcion' => decode($objetivo['descripcion'])
            ]);
        }

        if ($request->get('plan')['comisionactualizacion']) {
            $plan->comisionactualizacion()->delete();
            foreach ($request->get('plan')['comisionactualizacion'] as $comision) {
                $plan->comisionactualizacion()->create([
                    'cargo' => decode($comision['cargo']),
                    'nombre' => decode($comision['nombre']),
                    'vinculacion' => decode($comision['vinculacion'])
                ]);
            }
        } else {
            foreach ($request->get('plan')['comisionactualizacion'] as $comision) {
                $plan->comisionactualizacion()->create([
                    'cargo' => decode($comision['cargo']),
                    'nombre' => decode($comision['nombre']),
                    'vinculacion' => decode($comision['vinculacion'])
                ]);
            }
        };

        if ($request->get('plan')['areasdesempenio']) {
            foreach ($request->get('plan')['areasdesempenio'] as $areadesempenio) {
                if (isset($areadesempenio['id'])) {
                    $area = $plan->areasdesempenio()->where('id', $areadesempenio['id'])->firstOrFail();
                    $area->update([
                        'descripcion' => decode($areadesempenio['descripcion'])
                    ]);
                    if (count($areadesempenio['competenciasespecificas']) > 0) {
                        foreach ($areadesempenio['competenciasespecificas'] as $competenciaespecifica) {
                            if (isset($competenciaespecifica['id'])) {
                                $especifica = CompetenciaEspecifica::where('id', $competenciaespecifica['id'])->first();
                                $especifica->update([
                                    'descripcion' => decode($competenciaespecifica['descripcion'])
                                ]);
                                if (count($competenciaespecifica['unidadescompetenciasespecificas']) > 0) {
                                    foreach ($competenciaespecifica['unidadescompetenciasespecificas'] as $unidadcompetenciaespecifica) {
                                        if (isset($unidadcompetenciaespecifica['id'])) {
                                            $unidad = UnidadCompetencia::where('id', $unidadcompetenciaespecifica['id'])->first();
                                            $unidad->update([
                                                'descripcion' => decode($unidadcompetenciaespecifica['descripcion']),
                                                'codigo' => $unidadcompetenciaespecifica['codigo']
                                            ]);
                                        } else {
                                            UnidadCompetencia::create([
                                                'descripcion' => decode($unidadcompetenciaespecifica['descripcion']),
                                                'codigo' => $unidadcompetenciaespecifica['codigo'],
                                                'competencia_type' => 'App\Models\Sga\CompetenciaEspecifica',
                                                'competencia_id' => $competenciaespecifica['id']
                                            ]);
                                        }
                                    }
                                }
                            } else {
                                CompetenciaEspecifica::create([
                                    'descripcion' => decode($competenciaespecifica['descripcion']),
                                    'area_desempenio_id' => $areadesempenio['id']
                                ]);
                            }
                        }
                    }
                } else {
                    $area = $plan->areasdesempenio()->create([
                        'descripcion' => decode($areadesempenio['descripcion'])
                    ]);
                    if (count($areadesempenio['competenciasespecificas']) > 0) {
                        foreach ($areadesempenio['competenciasespecificas'] as $competenciaespecifica) {
                            $competencia = CompetenciaEspecifica::create([
                                'descripcion' => decode($competenciaespecifica['descripcion']),
                                'area_desempenio_id' => $area->id
                            ]);
                            if (count($competenciaespecifica['unidadescompetenciasespecificas']) > 0) {
                                foreach ($competenciaespecifica['unidadescompetenciasespecificas'] as $unidadcompetenciaespecifica) {
                                    UnidadCompetencia::create([
                                        'descripcion' => decode($unidadcompetenciaespecifica['descripcion']),
                                        'codigo' => $unidadcompetenciaespecifica['codigo'],
                                        'competencia_type' => 'App\Models\Sga\CompetenciaEspecifica',
                                        'competencia_id' => $competencia->id
                                    ]);
                                }
                            }
                        }
                    }
                }
            }
        };


        if ($request->get('plan')['diagnosticocarrera']) {
            $plan->diagnosticocarrera()->delete();
            foreach ($request->get('plan')['diagnosticocarrera'] as $foda) {
                $plan->diagnosticocarrera()->create([
                    'titulo' => decode($foda['titulo']),
                    'fortalezas' => decode($foda['fortalezas']),
                    'debilidades' => decode($foda['debilidades']),
                    'oportunidades' => decode($foda['oportunidades']),
                    'amenazas' => decode($foda['amenazas']),
                    'info_complementaria' => decode($foda['info_complementaria'])
                ]);
            }
        } else {
            foreach ($request->get('plan')['diagnosticocarrera'] as $foda) {
                $plan->diagnosticocarrera()->create([
                    'titulo' => decode($foda['titulo']),
                    'fortalezas' => decode($foda['fortalezas']),
                    'debilidades' => decode($foda['debilidades']),
                    'oportunidades' => decode($foda['oportunidades']),
                    'amenazas' => decode($foda['amenazas']),
                    'info_complementaria' => decode($foda['info_complementaria'])
                ]);
            }
        }


        $plan->controldocumentos()->delete();
        foreach ($request->get('plan')['controldocumentos'] as $controldocumento) {
            $plan->controldocumentos()->create([
                'accion' => decode($controldocumento['accion']),
                'cargo' => decode($controldocumento['cargo']),
                'nombre' => decode($controldocumento['nombre']),
                'fecha' => $controldocumento['fecha']
            ]);
        }


        if ($plan->misionf_id) {
            $mision = Mision::where('id', $plan->misionf_id)->first();
            $mision->update([
                'descripcion_mision' => decode($request->get('plan')['mision']['descripcion_mision'])
            ]);
        } else {
            $misionf = Mision::create([
                'descripcion_mision' => decode($request->get('plan')['mision']['descripcion_mision'])
            ]);
            $plan->update([
                'misionf_id' => $misionf->id
            ]);
        };
        if ($plan->visionf_id) {
            $vision = Vision::where('id', $plan->visionf_id)->first();
            $vision->update([
                'descripcion_vision' => decode($request->get('plan')['vision']['descripcion_vision'])
            ]);
        } else {
            $visionf = Vision::create([
                'descripcion_vision' => decode($request->get('plan')['vision']['descripcion_vision'])
            ]);
            $plan->update([
                'visionf_id' => $visionf->id
            ]);
        };

        foreach ($request->get('plan')['cursos'] as $curso) {
            if (isset($curso['componente'])) {
                if ($curso['componente'] == 'investigacion') {
                    $investigacion = 1;
                } else {
                    $investigacion = 0;
                }
                if ($curso['componente'] == 'ciudadania') {
                    $ciudadania = 1;
                } else {
                    $ciudadania = 0;
                }
                if ($curso['componente'] == 'responsabilidad') {
                    $responsabilidad = 1;
                } else {
                    $responsabilidad = 0;
                }
                if ($curso['componente'] == 'experienciapre') {
                    $experienciapre = 1;
                } else {
                    $experienciapre = 0;
                }
                Curso::where('id', $curso['id'])->where('Curricula', $curricula->Curricula)->update([
                    'investigacion' => $investigacion,
                    'ciudadania' => $ciudadania,
                    'responsabilidad' => $responsabilidad,
                    'experienciapre' => $experienciapre,
                ]);
            }

            Curso::where('id', $curso['id'])->where('Curricula', $curricula->Curricula)->update([
                'unidad_competencia_id' => $curso['unidad_competencia_id'],
                'Ciclo' => $curso['Ciclo'],
                'curso_area_formativa_id' => $curso['curso_area_formativa_id'],
                'resumen' => decode($curso['resumen']),
                'plan_estudios_id' => $plan->id
            ]);

            $curso_plan = Curso::where('id', $curso['id'])->where('Curricula', $curricula->Curricula)->first();

            if (count($curso['capacidades']) > 0) {
                foreach ($curso['capacidades'] as $capacidad) {
                    if (isset($capacidad['id'])) {
                        $capa = PlanCapacidad::where('id', $capacidad['id'])->first();
                        $capa->update([
                            'nombre' => decode($capacidad['nombre'])
                        ]);
                    } else {
                        $curso_plan->capacidades()->create([
                            'nombre' => decode($capacidad['nombre'])
                        ]);
                    }
                }
            }
            if (count($curso['problemas']) > 0) {
                foreach ($curso['problemas'] as $problema) {
                    if (isset($problema['id'])) {
                        $proble = PlanProblema::where('id', $problema['id'])->first();
                        $proble->update([
                            'descripcion' => decode($problema['descripcion'])
                        ]);
                    } else {
                        $curso_plan->problemas()->create([
                            'descripcion' => decode($problema['descripcion'])
                        ]);
                    }
                }
            }
        }

        $plan->perfildocente()->delete();
        foreach ($request->get('plan')['perfildocente'] as $perfil) {
            $plan->perfildocente()->create([
                'descripcion' => decode($perfil['descripcion'])
            ]);
        }

        $plan->lineasinvestigacion()->delete();
        foreach ($request->get('plan')['lineasinvestigacion'] as $linea) {
            $plan->lineasinvestigacion()->create([
                'linea' => decode($linea['linea']),
                'definicion' => decode($linea['definicion']),
                'objetivos' => decode($linea['objetivos'])
            ]);
        }
        $plan->personaldirectivo()->delete();
        foreach ($request->get('plan')['personaldirectivo'] as $personal) {
            $plan->personaldirectivo()->create([
                'cargo' => decode($personal['cargo']),
                'nombre_completo' => decode($personal['nombre_completo']),
                'ultimo_grado' => decode($personal['ultimo_grado']),
                'condicion_cargo' => decode($personal['condicion_cargo']),
                'fecha_inicio' => $personal['fecha_inicio'],
                'fecha_termino' => $personal['fecha_termino']
            ]);
        }
        if ($request->get('plan')['nombrados']) {
            foreach ($request->get('plan')['nombrados'] as $nombrado) {
                if (isset($nombrado['pivot']['id'])) {
                    if (isset($nombrado['Trabajador'])) {
                        $plan_docente = PlanDocentes::where('id', $nombrado['pivot']['id'])->first();
                        $plan_docente->update([
                            'Trabajador' => $nombrado['Trabajador'],
                            'titulo' => decode($nombrado['pivot']['titulo']),
                            'especialidad' => decode($nombrado['pivot']['especialidad'])
                        ]);

                    } else {
                        PlanDocentes::create([
                            'Trabajador' => $nombrado['Trabajador'],
                            'titulo' => decode($nombrado['pivot']['titulo']),
                            'especialidad' => decode($nombrado['pivot']['especialidad'])
                        ]);
                    }
                } else {
                    PlanDocentes::create([
                        'Trabajador' => $nombrado['Trabajador'],
                        'titulo' => decode($nombrado['pivot']['titulo']),
                        'especialidad' => decode($nombrado['pivot']['especialidad']),
                        'plan_estudios_id' => $plan->id
                    ]);
                }
            }
        };


        if ($request->get('plan')['contratados']) {
            foreach ($request->get('plan')['contratados'] as $contratado) {
                if (isset($contratado['pivot']['id'])) {
                    if (isset($contratado['Trabajador'])) {
                        $plan_docente = PlanDocentes::where('id', $contratado['pivot']['id'])->first();
                        $plan_docente->update([
                            'Trabajador' => $contratado['Trabajador'],
                            'titulo' => decode($contratado['pivot']['titulo']),
                            'especialidad' => decode($contratado['pivot']['especialidad'])
                        ]);

                    } else {
                        PlanDocentes::create([
                            'Trabajador' => $contratado['Trabajador'],
                            'titulo' => decode($contratado['pivot']['titulo']),
                            'especialidad' => decode($contratado['pivot']['especialidad'])
                        ]);
                    }
                } else {
                    PlanDocentes::create([
                        'Trabajador' => $contratado['Trabajador'],
                        'titulo' => decode($contratado['pivot']['titulo']),
                        'especialidad' => decode($contratado['pivot']['especialidad']),
                        'plan_estudios_id' => $plan->id
                    ]);
                }
            }
        }


        if ($request->get('plan')['tipo_ambiente']) {
            foreach ($request->get('plan')['tipo_ambiente'] as $ambiente) {
                if (isset($ambiente['id'])) {
                    $tipoambiente = $plan->tipo_ambiente()->where('id', $ambiente['id'])->firstOrFail();
                    $tipoambiente->update([
                        'descripcion' => decode($ambiente['descripcion'])
                    ]);
                    if (count($ambiente['infraestructura']) > 0) {
                        foreach ($ambiente['infraestructura'] as $infra) {
                            if (isset($infra['id'])) {
                                $especifica = Infraestructura::where('id', $infra['id'])->first();
                                $especifica->update([
                                    'cantidad' => $infra['cantidad'],
                                    'capacidad' => decode($infra['capacidad'])
                                ]);
                                if (count($infra['equipamiento']) > 0) {
                                    foreach ($infra['equipamiento'] as $equi) {
                                        if (isset($equi['id'])) {
                                            $eq = Equipamiento::where('id', $equi['id'])->first();
                                            $eq->update([
                                                'descripcion' => decode($equi['descripcion']),
                                            ]);
                                        } else {
                                            Equipamiento::create([
                                                'descripcion' => decode($equi['descripcion']),
                                                'infraestructura_id' => $infra['id']
                                            ]);
                                        }
                                    }
                                }
                                if (count($infra['mobiliario']) > 0) {
                                    foreach ($infra['mobiliario'] as $mobi) {
                                        if (isset($mobi['id'])) {
                                            $mob = Mobiliario::where('id', $mobi['id'])->first();
                                            $mob->update([
                                                'descripcion' => decode($mobi['descripcion']),
                                            ]);
                                        } else {
                                            Mobiliario::create([
                                                'descripcion' => decode($mobi['descripcion']),
                                                'infraestructura_id' => $infra['id']
                                            ]);
                                        }
                                    }
                                }
                            } else {
                                Infraestructura::create([
                                    'cantidad' => $infra['cantidad'],
                                    'capacidad' => decode($infra['capacidad']),
                                    'tipo_ambiente_id' => $ambiente['id']
                                ]);
                            }
                        }
                    }
                } else {
                    $tipoambiente = $plan->tipo_ambiente()->create([
                        'descripcion' => decode($ambiente['descripcion'])
                    ]);
                    if (count($ambiente['infraestructura']) > 0) {
                        foreach (($ambiente['infraestructura']) as $infra) {
                            $inf = Infraestructura::create([
                                'cantidad' => $infra['cantidad'],
                                'capacidad' => decode($infra['capacidad']),
                                'tipo_ambiente_id' => $tipoambiente->id
                            ]);
                            if (count($infra['equipamiento']) > 0) {
                                foreach ($infra['equipamiento'] as $equi) {
                                    Equipamiento::create([
                                        'descripcion' => decode($equi['descripcion']),
                                        'infraestructura_id' => $inf->id
                                    ]);
                                }
                            }
                            if (count($infra['mobiliario']) > 0) {
                                foreach ($infra['mobiliario'] as $mobi) {
                                    Mobiliario::create([
                                        'descripcion' => decode($mobi['descripcion']),
                                        'infraestructura_id' => $inf->id
                                    ]);
                                }
                            }
                        }
                    }
                }
            }
        };

        $plan->recursosdidacticos()->delete();
        foreach ($request->get('plan')['recursosdidacticos'] as $recurso) {
            $plan->recursosdidacticos()->create([
                'cantidad' => $recurso['cantidad'],
                'descripcion' => decode($recurso['descripcion'])
            ]);
        }
        $plan->certificacionprogresiva()->delete();
        foreach ($request->get('plan')['certificaciones'] as $certificacion) {
            $plan->certificacionprogresiva()->create([
                'requisitos' => $certificacion['requisitos'],
                'denominacioncertificado' => $certificacion['denominacioncertificado'],
                'periodoevaluacion' => $certificacion['periodoevaluacion'],
                'unidadresponsable' => $certificacion['unidadresponsable']
            ]);
        }

        $curso_array = collect();
        if ($request->get('plan')['evaluacionescoherenciagenericas']) {
            foreach ($request->get('plan')['evaluacionescoherenciagenericas'] as $curso_id => $genericas) {
                $contador = 0;
                foreach ($genericas as $competencia_id => $competencia) {
                    if ($competencia['calificacion'] == '3') {
                        $contador++;
                    }
                }
                $curso_array[$curso_id] = $contador;
            }
        };

        if ($request->get('plan')['evaluacionescoherenciaespecificas']) {
            foreach ($request->get('plan')['evaluacionescoherenciaespecificas'] as $curso_id => $especifica) {
                $cont = 0;
                foreach ($especifica as $competencia_id => $competenciae) {
                    if ($competenciae['calificacion'] == '3') {
                        $cont++;
                    }
                }
                if (isset($curso_array[$curso_id])) {
                    $curso_array[$curso_id] = $cont + $curso_array[$curso_id];
                } else {
                    $curso_array[$curso_id] = $cont;
                }
            }
        };

        foreach ($curso_array as $key => $item) {
            if ($item >= 2) {
                $curso = Curso::where('id', $key)->first();

                return response(['mensaje' => 'Solo puede ingresar una calificación de 3 en: ' . $curso->Nombre], 402);
            }
        }

        if ($request->get('plan')['evaluacionescoherenciagenericas']) {
            foreach ($request->get('plan')['evaluacionescoherenciagenericas'] as $curso_id => $genericas) {
                foreach ($genericas as $competencia_id => $competencia) {
                    foreach ($competencia['competencia'] as $compe) {
                        if ($competencia['evaluacion_coherencia_id'] != 0) {
                            $evaluacion = EvaluacionCoherencia::findOrFail($competencia['evaluacion_coherencia_id']);
                            $evaluacion->update([
                                'curso_id' => $curso_id,
                                'calificacion' => $competencia['calificacion'],
                                'competencia_id' => $compe['competencia_id'],
                                'competencia_type' => $compe['competencia_type']
                            ]);
                        } else {
                            EvaluacionCoherencia::create([
                                'curso_id' => $curso_id,
                                'calificacion' => $competencia['calificacion'],
                                'competencia_id' => $compe['competencia_id'],
                                'competencia_type' => $compe['competencia_type']
                            ]);
                        }
                    }
                }
            }
        }

        if ($request->get('plan')['evaluacionescoherenciaespecificas']) {
            foreach ($request->get('plan')['evaluacionescoherenciaespecificas'] as $curso_id => $especifica) {
                foreach ($especifica as $competencia_id => $competenciae) {
                    foreach ($competenciae['competencia'] as $compe) {
                        if ($competenciae['evaluacion_coherencia_id'] != 0) {
                            $evaluacion = EvaluacionCoherencia::findOrFail($competenciae['evaluacion_coherencia_id']);
                            $evaluacion->update(['curso_id' => $curso_id,
                                'calificacion' => $competenciae['calificacion'],
                                'competencia_id' => $compe['competencia_id'],
                                'competencia_type' => $compe['competencia_type']]);
                        } else {
                            EvaluacionCoherencia::create([
                                'curso_id' => $curso_id,
                                'calificacion' => $competenciae['calificacion'],
                                'competencia_id' => $compe['competencia_id'],
                                'competencia_type' => $compe['competencia_type']
                            ]);
                        }
                    }
                }
            }

        };

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public
    function destroy($id)
    {
        //
    }

    public function cargarplan(Escuela $escuela)
    {
      //  return abort(403, 'No se puede modificar');
        $curricula = Curricula::where('Escuela', $escuela->escuela_id)->where('actualizacion', 1)
            ->orderBy('Curricula', 'Desc')->firstOrFail();

        $plan = PlanEstudio::where('escuela_id', $escuela->id)->where('curricula', $curricula->Curricula)->first();
        $plan->cursos = $escuela->cursos()->where('Curricula', $curricula->Curricula)->with('capacidades')->with('problemas')
            ->with('unidadescompetencias')->with('ciclo')->get()->sortBy('ciclo.Numero');

        $plan->cursos->map(function ($curso) {
            $curso->problemas->map(function ($problema) {
                $problema->descripcion = encode($problema->descripcion);
                return $problema;
            });
            $curso->Ciclo = encode(trim($curso->Ciclo));
            $curso->cicloinicial = encode($curso->Ciclo);
            $curso->Nombre = encode($curso->Nombre);

            if ($curso->unidadescompetencias) {
                $curso->unidadescompetencias->descripcion = encode($curso->unidadescompetencias->descripcion);
                $curso->unidadescompetencias->codigo = encode($curso->unidadescompetencias->codigo);
                $curso->unidadescompetencias->escuela_id = encode($curso->unidadescompetencias->escuela_id);
            }

            $curso->resumen = encode($curso->resumen);
            $curso->nombre_equipo_especializado = encode($curso->nombre_equipo_especializado);
            $curso->valorcompetencia = '';
            $curso->load('prerequisitos.curso_pre');

            if ($curso->investigacion) {
                $curso->componente = 'investigacion';
            }
            if ($curso->ciudadania) {
                $curso->componente = 'ciudadania';
            }
            if ($curso->responsabilidad) {
                $curso->componente = 'responsabilidad';
            }
            if ($curso->experienciapre) {
                $curso->componente = 'experienciapre';
            }
            $curso->capacidades->map(function ($capacidad) {
                $capacidad->nombre = encode($capacidad->nombre);
                return $capacidad;
            });
            return $curso;
        });

        $plan->competenciasgenericas = CompetenciaGenerica::get();
        $plan->competenciasgenericas->map(function ($generica) {
            $generica->descripcion = encode($generica->descripcion);
            $generica->codigo = encode($generica->codigo);
            return $generica;
        });

        $plan->codigo = encode($escuela->escuela_id . '-' . $curricula->Curricula . '-2019');

        $plan->competencias = [[
            'id' => 'g',
            'nombre' => 'Genérica'
        ], [
            'id' => 'e',
            'nombre' => 'Específica'
        ]];
        $llenardocumentos = [[
            'accion' => 'Elaboró',
        ], [
            'accion' => 'Revisó',
        ], [
            'accion' => 'Aprobó',
        ], [
            'accion' => 'Institucionalizó',
        ]];

        if ($plan->controldocumentos->count() > 0) {
            $plan->controldocumentos->map(function ($documento) {
                $documento->accion = encode($documento->accion);
                $documento->cargo = encode($documento->cargo);
                $documento->nombre = encode($documento->nombre);
                return $documento;
            });
        } else {
            foreach ($llenardocumentos as $llenardocumento) {
                $plan->controldocumentos()->create([
                    'accion' => $llenardocumento['accion']
                ]);
            };
            $plan->controldocumentos->map(function ($documento) {
                $documento->accion = encode($documento->accion);
                $documento->cargo = encode($documento->cargo);
                $documento->nombre = encode($documento->nombre);
                return $documento;
            });
        }

        $plan->areaformativa = CursoAreaFormativa::get();
        $plan->areaformativa->map(function ($area) {
            $area->nombre = encode($area->nombre);
            return $area;
        });
        /* $plan->tipo_ambiente->map(function ($ambiente) {
             $ambiente->descripcion = encode($ambiente->descripcion);
             return $ambiente;
         });*/
        $plan->objetivos->map(function ($objetivo) {
            $objetivo->descripcion = encode($objetivo->descripcion);
            return $objetivo;
        });
        $plan->baseslegales->map(function ($base) {
            $base->nombre = encode($base->nombre);
            return $base;
        });
        $plan->resoluciones->map(function ($resolucion) {
            $resolucion->descripcion = encode($resolucion->descripcion);
            return $resolucion;
        });
        $plan->diagnosticocarrera->map(function ($diagnostico) {
            $diagnostico->titulo = encode($diagnostico->titulo);
            $diagnostico->fortalezas = encode($diagnostico->fortalezas);
            $diagnostico->debilidades = encode($diagnostico->debilidades);
            $diagnostico->oportunidades = encode($diagnostico->oportunidades);
            $diagnostico->amenazas = encode($diagnostico->amenazas);
            $diagnostico->info_complementaria = encode($diagnostico->info_complementaria);
            return $diagnostico;
        });
        $plan->comisionactualizacion->map(function ($comision) {
            $comision->cargo = encode($comision->cargo);
            $comision->nombre = encode($comision->nombre);
            $comision->vinculacion = encode($comision->vinculacion);
            return $comision;
        });
        $plan->personaldirectivo->map(function ($directivo) {
            $directivo->cargo = encode($directivo->cargo);
            $directivo->nombre_completo = encode($directivo->nombre_completo);
            $directivo->ultimo_grado = encode($directivo->ultimo_grado);
            $directivo->condicion_cargo = encode($directivo->condicion_cargo);
            return $directivo;
        });
        $plan->perfildocente->map(function ($perfi) {
            $perfi->descripcion = encode($perfi->descripcion);
            return $perfi;
        });
        $plan->lineasinvestigacion->map(function ($linea) {
            $linea->linea = encode($linea->linea);
            $linea->definicion = encode($linea->definicion);
            $linea->objetivos = encode($linea->objetivos);
            return $linea;
        });
        $plan->tipo_ambiente->map(function ($ambiente) {
            $ambiente->descripcion = encode($ambiente->descripcion);
            $ambiente->infraestructura->map(function ($infra) {
                $infra->capacidad = encode($infra->capacidad);
                $infra->mobiliario->map(function ($mobi) {
                    $mobi->descripcion = encode($mobi->descripcion);
                    return $mobi;
                });
                return $infra;
            });
            return $ambiente;
        });
        $plan->tipo_ambiente->map(function ($ambiente) {
            $ambiente->descripcion = encode($ambiente->descripcion);
            $ambiente->infraestructura->map(function ($infra) {
                $infra->capacidad = encode($infra->capacidad);
                $infra->equipamiento->map(function ($equi) {
                    $equi->descripcion = encode($equi->descripcion);
                    return $equi;
                });
                return $infra;
            });
            return $ambiente;
        });
        $plan->areasdesempenio->map(function ($area) {
            $area->descripcion = encode($area->descripcion);
            $area->competenciasespecificas->map(function ($especifica) {
                $especifica->descripcion = encode($especifica->descripcion);
                $especifica->unidadescompetenciasespecificas->map(function ($unidad) {
                    $unidad->descripcion = encode($unidad->descripcion);
                    $unidad->competencia_type = encode($unidad->competencia_type);
                    $unidad->codigo = encode($unidad->codigo);
                });
            });
        });
        $plan->competenciasacademicas->map(function ($competencia) {
            $competencia->descripcion = encode($competencia->descripcion);
            return $competencia;
        });
        $plan->controlcambios->map(function ($cambio) {
            $cambio->version = encode($cambio->version);
            $cambio->aprobo = encode($cambio->aprobo);
            $cambio->descripcion = encode($cambio->descripcion);
            $cambio->instrumento = encode($cambio->instrumento);
            return $cambio;
        });
        $mi = $plan->mision()->first();
        if (is_null($mi)) {
            $plan->mision = ['descripcion_mision' => ''];
        } else {
            $plan->mision->descripcion_mision = encode($plan->mision->descripcion_mision);
        }
        $vi = $plan->vision()->first();
        if (is_null($vi)) {
            $plan->vision = ['descripcion_vision' => ''];
        } else {
            $plan->vision->descripcion_vision = encode($plan->vision->descripcion_vision);
        }
        $plan->docentes = Trabajador::get();
        $plan->docentes->map(function ($docente) {
            $docente->ApellidoPaterno = encode($docente->ApellidoPaterno);
            $docente->ApellidoMaterno = encode($docente->ApellidoMaterno);
            $docente->Nombre = encode($docente->Nombre);
            $docente->NombreCompleto = encode($docente->NombreCompleto);
            $docente->Telefono = encode($docente->Telefono);
            $docente->TelefonoEmergencia = encode($docente->TelefonoEmergencia);
            $docente->Celular = encode($docente->Celular);
            $docente->Direccion = encode($docente->Direccion);
            $docente->PaginaWeb = encode($docente->PaginaWeb);
            $docente->Email = encode($docente->Email);
            $docente->Observaciones = encode($docente->Observaciones);
            $docente->Profesion = encode($docente->Profesion);
            $docente->Foto = encode($docente->Foto);
            $docente->remember_token = encode($docente->remember_token);
            return $docente;
        });
        $plan->docentesnombrados = Trabajador::with('grado')->where('Condicion', '01')->get();
        $plan->docentesnombrados->map(function ($docentenombrado) {
            $docentenombrado->ApellidoPaterno = encode($docentenombrado->ApellidoPaterno);
            $docentenombrado->ApellidoMaterno = encode($docentenombrado->ApellidoMaterno);
            $docentenombrado->Nombre = encode($docentenombrado->Nombre);
            $docentenombrado->NombreCompleto = encode($docentenombrado->NombreCompleto);
            $docentenombrado->Telefono = encode($docentenombrado->Telefono);
            $docentenombrado->TelefonoEmergencia = encode($docentenombrado->TelefonoEmergencia);
            $docentenombrado->Celular = encode($docentenombrado->Celular);
            $docentenombrado->Direccion = encode($docentenombrado->Direccion);
            $docentenombrado->PaginaWeb = encode($docentenombrado->PaginaWeb);
            $docentenombrado->Email = encode($docentenombrado->Email);
            $docentenombrado->Observaciones = encode($docentenombrado->Observaciones);
            $docentenombrado->Profesion = encode($docentenombrado->Profesion);
            $docentenombrado->Foto = encode($docentenombrado->Foto);
            $docentenombrado->remember_token = encode($docentenombrado->remember_token);
            return $docentenombrado;
        });
        $plan->docentescontratados = Trabajador::with('grado')->where('Condicion', '02')->get();
        $plan->docentescontratados->map(function ($docentecontratado) {
            $docentecontratado->ApellidoPaterno = encode($docentecontratado->ApellidoPaterno);
            $docentecontratado->ApellidoMaterno = encode($docentecontratado->ApellidoMaterno);
            $docentecontratado->Nombre = encode($docentecontratado->Nombre);
            $docentecontratado->NombreCompleto = encode($docentecontratado->NombreCompleto);
            $docentecontratado->Telefono = encode($docentecontratado->Telefono);
            $docentecontratado->TelefonoEmergencia = encode($docentecontratado->TelefonoEmergencia);
            $docentecontratado->Celular = encode($docentecontratado->Celular);
            $docentecontratado->Direccion = encode($docentecontratado->Direccion);
            $docentecontratado->PaginaWeb = encode($docentecontratado->PaginaWeb);
            $docentecontratado->Email = encode($docentecontratado->Email);
            $docentecontratado->Observaciones = encode($docentecontratado->Observaciones);
            $docentecontratado->Profesion = encode($docentecontratado->Profesion);
            $docentecontratado->Foto = encode($docentecontratado->Foto);
            $docentecontratado->remember_token = encode($docentecontratado->remember_token);
            return $docentecontratado;
        });
        $plan->nombrados = $plan->plandocentes()->select('Trabajador.Trabajador')->where('Condicion', '01')->get();
        $plan->nombrados->map(function ($nombrado) {
            $nombrado->pivot->titulo = encode($nombrado->pivot->titulo);
            $nombrado->pivot->especialidad = encode($nombrado->pivot->especialidad);
            return $nombrado;
        });
        $plan->contratados = $plan->plandocentes()->select('Trabajador.Trabajador')->where('Condicion', '02')->get();

        $plan->contratados->map(function ($contratado) {
            $contratado->pivot->titulo = encode($contratado->pivot->titulo);
            $contratado->pivot->especialidad = encode($contratado->pivot->especialidad);
            return $contratado;
        });
        $plan->recursosdidacticos = $plan->recursos_didacticos()->get();
        $plan->recursosdidacticos->map(function ($recurso) {
            $recurso->descripcion = encode($recurso->descripcion);
            return $recurso;
        });
        $plan->certificaciones = $plan->certificacionprogresiva()->get();
        $evaluacionescoherenciagenericas = [];

        foreach ($plan->cursos as $curso) {
            foreach ($plan->competenciasgenericas as $competenciagenerica) {
                $evaluacion = EvaluacionCoherencia::where('curso_id', $curso->id)->where('competencia_id', $competenciagenerica->id)
                    ->where('competencia_type', 'App\Models\Sga\CompetenciaGenerica')->first();
                if ($evaluacion) {
                    $evaluacionescoherenciagenericas[$curso->id][$competenciagenerica->id] = [
                        'curso_id' => $curso->id,
                        'evaluacion_coherencia_id' => $evaluacion->id,
                        'competencia' => [
                            [
                                'competencia_id' => $competenciagenerica->id,
                                'competencia_type' => 'App\Models\Sga\CompetenciaGenerica'
                            ]
                        ],
                        'calificacion' => $evaluacion->calificacion
                    ];
                } else {
                    $evaluacionescoherenciagenericas[$curso->id][$competenciagenerica->id] = [
                        'curso_id' => $curso->id,
                        'evaluacion_coherencia_id' => 0,
                        'competencia' => [
                            [
                                'competencia_id' => $competenciagenerica->id,
                                'competencia_type' => 'App\Models\Sga\CompetenciaGenerica'
                            ]
                        ],
                        'calificacion' => ''
                    ];
                }
            }
        };
        $plan->evaluacionescoherenciagenericas = $evaluacionescoherenciagenericas;
        $evaluacionescoherenciaespecificas = [];
        foreach ($plan->cursos as $curso) {
            foreach ($plan->areasdesempenio as $area) {
                foreach ($area->competenciasespecificas as $competenciaespecifica) {
                    $evaluacion = EvaluacionCoherencia::where('curso_id', $curso->id)->where('competencia_id', $competenciaespecifica->id)
                        ->where('competencia_type', 'App\Models\Sga\CompetenciaEspecifica')->first();
                    if ($evaluacion) {
                        $evaluacionescoherenciaespecificas[$curso->id][$competenciaespecifica->id] = [
                            'curso_id' => $curso->id,
                            'evaluacion_coherencia_id' => $evaluacion->id,

                            'competencia' => [
                                [
                                    'competencia_id' => $competenciaespecifica->id,
                                    'competencia_type' => 'App\Models\Sga\CompetenciaEspecifica'
                                ]
                            ],
                            'calificacion' => $evaluacion->calificacion
                        ];
                    } else {
                        $evaluacionescoherenciaespecificas[$curso->id][$competenciaespecifica->id] = [
                            'curso_id' => $curso->id,
                            'evaluacion_coherencia_id' => 0,

                            'competencia' => [
                                [
                                    'competencia_id' => $competenciaespecifica->id,
                                    'competencia_type' => 'App\Models\Sga\CompetenciaEspecifica'
                                ]
                            ],
                            'calificacion' => ''
                        ];
                    }

                }
            };
            $plan->evaluacionescoherenciaespecificas = $evaluacionescoherenciaespecificas;
        }
        $plan->porcentaje = 0;
        if ($plan->denominacion) {
            $plan->porcentaje = $plan->porcentaje + 0.2;
        }
        if (count($plan->resoluciones) > 0) {
            $plan->porcentaje = $plan->porcentaje + 0.5;
        }

        if ($plan->resolucion_aprobacion) {
            $plan->porcentaje = $plan->porcentaje + 0.2;
        }
        if (count($plan->controldocumentos)) {
            $plan->porcentaje = $plan->porcentaje + 1.2;
        }

        if (count($plan->controlcambios)) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }

        if (count($plan->comisionactualizacion)) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }

        if (count($plan->baseslegales)) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }

        if ($plan->mision) {
            $plan->porcentaje = $plan->porcentaje + .2;
        }
        if ($plan->vision) {
            $plan->porcentaje = $plan->porcentaje + .2;
        }

        if ($plan->justificacion) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }
        if (count($plan->objetivos) > 0) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }
        if ($plan->fundamentacion_carrera) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }

        if (count($plan->diagnosticocarrera) > 0) {
            $plan->porcentaje = $plan->porcentaje + 4;
        }

        if (count($plan->competenciasacademicas) > 0) {
            $plan->porcentaje = $plan->porcentaje + 2;
        }
        if ($plan->requisitos_ingreso) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }
        if (count($plan->areasdesempenio) > 0) {
            $plan->porcentaje = $plan->porcentaje + 5.5;
            /*foreach ($plan->areasdesempenio as $area) {
                if (count($area->competenciasespecificas) > 0) {
                    $plan->porcentaje = $plan->porcentaje + (2 * ((count($area->competenciasespecificas)) / (count($area->competenciasespecificas))));
                    foreach ($area->competenciasespecificas as $especifica) {
                        if (count($especifica->unidadescompetenciasespecificas) > 0) {
                            $plan->porcentaje = $plan->porcentaje + (1.5 * ((count($especifica->unidadescompetenciasespecificas)) / (count($especifica->unidadescompetenciasespecificas))));
                        }
                    }
                }
            }*/
        };
        $numc = 0;
        foreach ($plan->cursos as $curso) {
            if ($curso->unidad_competencia_id) {
                $numc++;
            }
        }
        if ($numc == (count($plan->cursos))) {
            $numc = 10;
        } else {
            $numc = ((10 * $numc) / (count($plan->cursos)));
        }

        $plan->porcentaje = $plan->porcentaje + $numc;

        $numco = 0;
        foreach ($plan->cursos as $curso) {
            if ($curso->curso_area_formativa_id || $curso->investigacion || $curso->ciudadania || $curso->responsabilidad || $curso->experienciapre) {
                $numco++;
            }
        }
        if ($numco == (count($plan->cursos))) {
            $numco = 6;
        } else {
            $numco = ((6 * $numco) / (count($plan->cursos)));
        }
        $plan->porcentaje = $plan->porcentaje + $numco;
        $numcr = 0;
        foreach ($plan->cursos as $curso) {
            if ($curso->resumen) {
                $numcr++;
            }
        }
        if ($numcr == (count($plan->cursos))) {
            $numcr = 15;
        } else {
            $numcr = ((15 * $numcr) / (count($plan->cursos)));
        }
        $plan->porcentaje = $plan->porcentaje + $numcr;

        if (count($plan->perfildocente) > 0) {
            $plan->porcentaje = $plan->porcentaje + 2;
        }
        if ($plan->lineamientos_metodologicos) {
            $plan->porcentaje = $plan->porcentaje + 2;
        }
        if (count($plan->lineasinvestigacion) > 0) {
            $plan->porcentaje = $plan->porcentaje + 4;
        }
        if ($plan->vinculo_ense_apren) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }
        if ($plan->practicas_pre) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }
        if ($plan->vinculo_formativo) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }
        if ($plan->eval_fin_carrera) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }
        if ($plan->requisitos_egreso) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }
        if ($plan->requisitos_bachiller) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }
        if ($plan->requisitos_titulo) {
            $plan->porcentaje = $plan->porcentaje + 1;
        }

        if (count($plan->personaldirectivo) > 0) {
            $plan->porcentaje = $plan->porcentaje + 2;
        }
        if (count($plan->plandocentes()->get()) > 0) {
            $plan->porcentaje = $plan->porcentaje + 6;
        }
        if (count($plan->tipo_ambiente) > 0) {
            $plan->porcentaje = $plan->porcentaje + 6;
        }
        if (count($plan->recursosdidacticos) > 0) {
            $plan->porcentaje = $plan->porcentaje + 4;
        }
        if (count($plan->certificacionprogresiva) > 0) {
            $plan->porcentaje = $plan->porcentaje + 3;
        }
        $calif = 0;
        foreach ($plan->cursos as $curso) {
            foreach ($plan->competenciasgenericas as $competenciagenerica) {
                $evaluacion = EvaluacionCoherencia::where('curso_id', $curso->id)->where('competencia_id', $competenciagenerica->id)
                    ->where('competencia_type', 'App\Models\Sga\CompetenciaGenerica')->first();
                if ($evaluacion) {
                    if ($evaluacion->calificacion != 0) {
                        $calif++;
                    }
                }
            }
        };
        if ($calif == (count($plan->cursos) * 6)) {
            $calif = 7;
        } else {
            $calif = ((7 * $calif) / (count($plan->cursos) * 6));
        }
        $plan->porcentaje = $plan->porcentaje + $calif;

        $esp = 0;
        foreach ($plan->cursos as $curso) {
            foreach ($plan->areasdesempenio as $area) {
                foreach ($area->competenciasespecificas as $competenciaespecifica) {
                    $evaluacion = EvaluacionCoherencia::where('curso_id', $curso->id)->where('competencia_id', $competenciaespecifica->id)
                        ->where('competencia_type', 'App\Models\Sga\CompetenciaEspecifica')->first();
                    if ($evaluacion) {
                        if ($evaluacion->calificacion != 0) {
                            $esp++;
                        }
                    }
                }
            }
        };
        foreach ($plan->areasdesempenio as $area) {
            if (count($area->competenciasespecificas) > 0) {
                if ($esp == (count($plan->cursos) * (count($area->competenciasespecificas)))) {
                    $esp = 5;
                } else {
                    $esp = ((5 * $esp) / (count($plan->cursos) * (count($area->competenciasespecificas))));
                }
            }

        }

        $plan->porcentaje = $plan->porcentaje + $esp;
        $plan->porcentaje = number_format($plan->porcentaje, 2);
        if ($plan->porcentaje > 88) {
            $plan->porcentaje = 100.00;
        }

        return [
            'plan' => $plan,
        ];
    }

    public function cargarunidades($plan_id, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan_id);
        $unidadescompetencias = collect();
        $coleccion = collect();
        if ($request->get('competencia') == 'g') {
            $unidades = $plan->load('modelo_educativo.competenciasgenericas.unidadescompetenciasgenericas');
            foreach ($unidades->modelo_educativo->competenciasgenericas as $competenciasgenericas) {
                foreach ($competenciasgenericas->unidadescompetenciasgenericas as $unidadescompetenciasgenericas) {
                    if ($plan->escuela_id == (int)($unidadescompetenciasgenericas->escuela_id)) {
                        $unidadescompetenciasgenericas->descripcion = encode($unidadescompetenciasgenericas->descripcion);
                        $unidadescompetenciasgenericas->competencia_type = encode($unidadescompetenciasgenericas->competencia_type);
                        $unidadescompetenciasgenericas->codigo = encode($unidadescompetenciasgenericas->codigo);
                        $unidadescompetenciasgenericas->escuela_id = encode($unidadescompetenciasgenericas->escuela_id);
                        $unidadescompetencias->push($unidadescompetenciasgenericas);
                    }
                }
            }
        } else {
            $unidades = $plan->load('areasdesempenio.competenciasespecificas.unidadescompetenciasespecificas');
            foreach ($unidades->areasdesempenio as $areadesempenio) {
                foreach ($areadesempenio->competenciasespecificas as $competenciasespecificas) {
                    foreach ($competenciasespecificas->unidadescompetenciasespecificas as $unidadescompetenciasespecificas) {
                        $unidadescompetenciasespecificas->descripcion = encode($unidadescompetenciasespecificas->descripcion);
                        $unidadescompetenciasespecificas->competencia_type = encode($unidadescompetenciasespecificas->competencia_type);
                        $unidadescompetenciasespecificas->codigo = encode($unidadescompetenciasespecificas->codigo);
                        $unidadescompetenciasespecificas->escuela_id = encode($unidadescompetenciasespecificas->escuela_id);
                        $unidadescompetencias->push($unidadescompetenciasespecificas);
                    }
                }
            }
        }

        return [
            'unidadescompetencias' => $unidadescompetencias,
        ];
    }

    public function verplan(Escuela $escuela)
    {


        $curricula = Curricula::where('Escuela', $escuela->escuela_id)->where('Vigente', 1)->orderBy('Curricula', 'Desc')->firstOrFail();
        $ciclo = Ciclo::OrderBy('Numero', 'ASC')->get();
        $plan = PlanEstudio::where('escuela_id', $escuela->id)->first();
        $plan->cursos->map(function ($curso) {
            if ($curso->unidadescompetencias) {
                if ($curso->unidadescompetencias->competencia_type == 'App\Models\Sga\CompetenciaGenerica') {
                    $curso->competencia = CompetenciaGenerica::findOrFail($curso->unidadescompetencias->competencia_id);
                } else {
                    $curso->competencia = CompetenciaEspecifica::find($curso->unidadescompetencias->competencia_id);
                }
            }
            return $curso;
        });

        $plan->nombrados = $plan->plandocentes()->select('Trabajador.NombreCompleto', 'Trabajador.Grado')->where('Condicion', '01')->get();
        $plan->nombrados->map(function ($nombrado) {
            $nombrado->grado = Grado::findOrFail($nombrado->Grado);
            return $nombrado;
        });

        $plan->contratados = $plan->plandocentes()->select('Trabajador.NombreCompleto', 'Trabajador.Grado')->where('Condicion', '02')->get();

        $plan->contratados->map(function ($contratado) {
            $contratado->grado = Grado::findOrFail($contratado->Grado);
            return $contratado;
        });
        $plan->competenciasgenericas = CompetenciaGenerica::get();

        $numespec = 0;
        $espec = 1;
        foreach ($plan->areasdesempenio as $numarea => $area) {
            foreach ($area->competenciasespecificas as $numcompetencia => $especifica) {
                $numespec++;
            }
        }
        $evaluacionescoherenciagenericas = [];
        DB::connection('sqlsrv')->enableQueryLog();
        $start = microtime(true);

        foreach ($plan->cursos as $curso) {
            foreach ($plan->competenciasgenericas as $competenciagenerica) {
                $evaluacion = EvaluacionCoherencia::where('curso_id', $curso->id)->where('competencia_id', $competenciagenerica->id)
                    ->where('competencia_type', 'App\Models\Sga\CompetenciaGenerica')->first();
                $evaluacionescoherenciagenericas[$curso->id][$competenciagenerica->id] = [
                    'curso_id' => $curso->id,
                    'evaluacion_coherencia_id' => $evaluacion?$evaluacion->id:0,
                    'competencia' => [
                        [
                            'competencia_id' => $competenciagenerica->id,
                            'competencia_type' => 'App\Models\Sga\CompetenciaGenerica'
                        ]
                    ],
                    'calificacion' => $evaluacion?$evaluacion->calificacion:0
                ];
            }
        };
        $plan->evaluacionescoherenciagenericas = $evaluacionescoherenciagenericas;

        $time = microtime(true) - $start;
        //  dd($time);
        //  dd(DB::connection('sqlsrv')->getQueryLog());

        $evaluacionescoherenciaespecificas = [];
        foreach ($plan->cursos as $curso) {
            foreach ($plan->areasdesempenio as $area) {
                foreach ($area->competenciasespecificas as $competenciaespecifica) {
                    $evaluacion = EvaluacionCoherencia::where('curso_id', $curso->id)->where('competencia_id', $competenciaespecifica->id)
                        ->where('competencia_type', 'App\Models\Sga\CompetenciaEspecifica')->first();
                    $evaluacionescoherenciaespecificas[$curso->id][$competenciaespecifica->id] = [
                        'curso_id' => $curso->id,
                        'evaluacion_coherencia_id' => $evaluacion?$evaluacion->id:0,
                        'competencia' => [
                            [
                                'competencia_id' => $competenciaespecifica->id,
                                'competencia_type' => 'App\Models\Sga\CompetenciaEspecifica'
                            ]
                        ],
                        'calificacion' => $evaluacion?$evaluacion->calificacion:0
                    ];
                }
            }
        }
        $plan->evaluacionescoherenciaespecificas = $evaluacionescoherenciaespecificas;

        //$plan->personaldirectivo=$plan->personaldirectivo()->orderBy('cargo')->get();

        $cursos = collect(DB::connection('sqlsrv')->select('kw_escuela_equivalencias ?,?,?', [$escuela->escuela_id, $curricula->Curricula, 'B']));

        $cursos->map(function ($curso) {
            $curso->nombre = encode($curso->nombre);
            $curso->nombrecurso = encode($curso->nombrecurso);
            return $curso;
        });
        /*
                if (user()->administrador()) {
                    return PDF::loadView('app.escuela.plan_estudios.plan_print_admin', compact('plan', 'escuela', 'curricula', 'ciclo', 'numespec', 'espec', 'cursos'))
                        ->setPaper('A3')
                        ->stream('Plan de estudios.pdf');
                }
        */
        $time = microtime(true) - $start;
        //dd($time);
        //  dd(DB::connection('sqlsrv')->getQueryLog());
        // return view('app.escuela.plan_estudios.plan_print_admin', compact('plan', 'escuela', 'curricula', 'ciclo', 'numespec', 'espec', 'cursos'));
        if (request()->has('plan1')) {
            return PDF::loadView('app.escuela.plan_estudios.plan_print_admin', compact('plan', 'escuela', 'curricula', 'ciclo', 'numespec', 'espec', 'cursos'))
                ->stream('Plan de estudios1 ' . $escuela->nombre . '.pdf');
        }
        return PDF::loadView('app.escuela.plan_estudios.plan_print_admin2', compact('plan', 'escuela', 'curricula', 'ciclo', 'numespec', 'espec', 'cursos'))
            ->stream('Plan de estudios2 - ' . $escuela->nombre . ' - ' . Carbon::now()->toDateTimeString() . '.pdf');
    }

    public function verplan_usako(Escuela $escuela)
    {
        $curricula = Curricula::where('Escuela', $escuela->escuela_id)->orderBy('Curricula', 'Desc')->firstOrFail();
        $ciclo = Ciclo::OrderBy('Numero', 'ASC')->get();
        $plan = PlanEstudio::where('escuela_id', $escuela->id)->first();
        $plan->cursos = $plan->cursos()->with('unidadescompetencias.competencia')->get();
        $plan->cursos->each(function ($curso) {
            return $curso->competencia = $curso->unidadescompetencias->competencia;
        });
        $plan->plandocentes = $plan->plandocentes()->select('Trabajador.NombreCompleto', 'Trabajador.Grado', 'Trabajador.Condicion')->with('grado')->get();
        $plan->nombrados = $plan->plandocentes->whereLoose('Condicion', '01');
        $plan->contratados = $plan->plandocentes->whereLoose('Condicion', '02');

        /*
     $time = microtime(true) - $start;
     dd(DB::connection('sqlsrv')->getQueryLog());
     dd($time);
        */
        $numespec = 0;
        $espec = 1;
        foreach ($plan->areasdesempenio as $numarea => $area) {
            foreach ($area->competenciasespecificas as $numcompetencia => $especifica) {
                $numespec++;
            }
        }
        $evaluacionescoherenciagenericas = [];

        $plan->competenciasgenericas = CompetenciaGenerica::get();
        $plan->competenciasgenericas->load(['evaluaciones' => function ($query) use ($plan) {
            return $query->whereIn('curso_id', $plan->cursos->pluck('id')->toArray());
        }]);
        foreach ($plan->cursos as $curso) {
            foreach ($plan->competenciasgenericas as $competenciagenerica) {
                $evaluacion = $competenciagenerica->evaluaciones->whereLoose('curso_id', $curso->id)->first();
                $evaluacionescoherenciagenericas[$curso->id][$competenciagenerica->id] = [
                    'curso_id' => $curso->id,
                    'evaluacion_coherencia_id' => $evaluacion->id,
                    'competencia' => [
                        [
                            'competencia_id' => $competenciagenerica->id,
                            'competencia_type' => 'App\Models\Sga\CompetenciaGenerica'
                        ]
                    ],
                    'calificacion' => $evaluacion->calificacion
                ];
            }
        };

        $plan->evaluacionescoherenciagenericas = $evaluacionescoherenciagenericas;
        DB::connection('sqlsrv')->enableQueryLog();

        $evaluacionescoherenciaespecificas = [];
        $plan->load(['areasdesempenio.competenciasespecificas.evaluaciones' => function ($query) use ($plan) {
            return $query->whereIn('curso_id', $plan->cursos->pluck('id')->toArray());
        }]);

        foreach ($plan->cursos as $curso) {
            foreach ($plan->areasdesempenio as $area) {
                foreach ($area->competenciasespecificas as $competenciaespecifica) {
                    $evaluacion = $competenciaespecifica->evaluaciones->whereLoose('curso_id', $curso->id)->first();
                    $evaluacionescoherenciaespecificas[$curso->id][$competenciaespecifica->id] = [
                        'curso_id' => $curso->id,
                        'evaluacion_coherencia_id' => $evaluacion->id,

                        'competencia' => [
                            [
                                'competencia_id' => $competenciaespecifica->id,
                                'competencia_type' => 'App\Models\Sga\CompetenciaEspecifica'
                            ]
                        ],
                        'calificacion' => $evaluacion->calificacion
                    ];
                }
            }
        }
        $plan->evaluacionescoherenciaespecificas = $evaluacionescoherenciaespecificas;
        //  dd(DB::connection('sqlsrv')->getQueryLog());

        //$plan->personaldirectivo=$plan->personaldirectivo()->orderBy('cargo')->get();

        $cursos = collect(DB::connection('sqlsrv')->select('kw_escuela_equivalencias ?,?,?', [$escuela->escuela_id, $curricula->Curricula, 'B']));

        $cursos->map(function ($curso) {
            $curso->nombre = encode($curso->nombre);
            $curso->nombrecurso = encode($curso->nombrecurso);
            return $curso;
        });

        $plan->load('cursos_electivos.ciclo');

        /*
                if (user()->administrador()) {
                    return PDF::loadView('app.escuela.plan_estudios.plan_print_admin', compact('plan', 'escuela', 'curricula', 'ciclo', 'numespec', 'espec', 'cursos'))
                        ->setPaper('A3')
                        ->stream('Plan de estudios.pdf');
                }
        */
        if (request()->has('plan1')) {
            dd('A');
            return PDF::loadView('app.escuela.plan_estudios.plan_print_admin', compact('plan', 'escuela', 'curricula', 'ciclo', 'numespec', 'espec', 'cursos'))
                ->stream('Plan de estudios ' . $escuela->nombre . '.pdf');
        }
        return PDF::loadView('app.escuela.plan_estudios.plan_print_admin2', compact('plan', 'escuela', 'curricula', 'ciclo', 'numespec', 'espec', 'cursos'))
            ->stream('Plan de estudios ' . $escuela->nombre . '.pdf');
    }

    public function ver_plan_calidad(Escuela $escuela, Request $request)
    {

        return view('app.escuela.plan_estudios.plan_calidad');
    }

    public function mostrar_escuelas()
    {
        $escuelas = collect(DB::connection('sqlsrv')->select("exec plan_curricular.cr_listar_escuelas_plan_estudios"));
        $escuelas = $this->convierteConsultaAObjeto($escuelas);
        return [
            'escuelas' => $escuelas,
        ];
    }

    public function guardar_observacion(Request $request)
    {
        $plan_id = $request->get('escuela')['plan_id'];
        $observacion = $request->get('escuela')['observacion'];
        if (user()->administrador()) {
            ObservacionCalidad::create([
                'plan_id' => $plan_id,
                'observacion' => $observacion,
                'fecha_observacion' => Carbon::now(),
                'user_id' => user()->id
            ]);
        } else {
            ObservacionCalidad::create([
                'plan_id' => $plan_id,
                'observacion' => $observacion,
                'nombre' => $request->get('escuela')['nombre'],
                'fecha_observacion' => Carbon::now(),
                'user_id' => user()->id
            ]);
        }
    }

    public function validar_plan($plan_id, $validacion)
    {

        $plan = PlanEstudio::findOrFail($plan_id);
        if ($validacion == 1) {
            $plan->update([
                'validacion_calidad' => 0
            ]);
        } else {
            $plan->update([
                'validacion_calidad' => 1
            ]);
        }
    }

    public function ver_Observaciones(Escuela $escuela)
    {
        $escuela_id = (int)$escuela->id;

        $plan = PlanEstudio::where('escuela_id', $escuela_id)->first();
        $observaciones = ObservacionCalidad::where('plan_id', $plan->id)->get();

        return view('app.escuela.plan_estudios.ver_observaciones_ogcu', compact('escuela', 'observaciones'));
    }

    public function ver_escuelas()
    {
        return view('app.escuela.plan_estudios.ver_escuela', compact(user()->escuelas));
    }

    public function cargar_observaciones($plan_id)
    {
        $observaciones = ObservacionCalidad::where('plan_id', $plan_id)->get();
        $observaciones->map(function ($obs) {
            $obs->observacion = encode($obs->observacion);
            $obs->nombre = encode($obs->nombre);
            $obs->usuario_actual = user()->id;
            return $obs;
        });
        return [
            'observaciones' => $observaciones
        ];
    }

    public function escuelas()
    {
        return view('app.escuela.plan_estudios.ver_escuelas', compact(user()->escuelas));
    }

    public function verplanes()
    {
        $escuelas = user()->escuelas()->where('activo', 1)->orderBy('nombre')->get();
        $curriculas = Curricula::where('actualizacion', 1)->whereIn('Escuela', user()->escuelas()->pluck('escuelas.escuela_id')->toArray())->get();

        $escuelas->map(function($e) use($curriculas){
            $e->curricula = $curriculas->whereLoose('Escuela', $e->escuela_id)->first()?$curriculas->whereLoose('Escuela', $e->escuela_id)->first()->Curricula:'- No definido -';
            $e->curricula_nombre = $curriculas->whereLoose('Escuela', $e->escuela_id)->first()?$curriculas->whereLoose('Escuela', $e->escuela_id)->first()->Descripcion:'- No definido -';
            return $e;
        });

        //$escuelas = $escuelas->sortBy('curricula');

        return view('app.escuela.plan_estudios.ver_planes', compact('escuelas'));
    }
}


