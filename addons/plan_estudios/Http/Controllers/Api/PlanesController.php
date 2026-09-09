<?php

namespace PlanEstudios\Http\Controllers\Api;

use App\Ciclo;
use App\Curso;
use App\EquivalenciaDoble;
use App\EquivalenciaSimple;
use App\Models\Sga\CompetenciaEspecifica;
use App\Models\Sga\CursoAreaFormativa;
use App\Models\Sga\EvaluacionCoherencia;
use App\Models\Sga\Mision;
use App\Models\Sga\PlanCapacidad;
use App\Models\Sga\PlanEstudio;
use App\Models\Sga\TipoAmbiente;
use App\Models\Sga\ValoracionGrupo;
use App\Models\Sga\Vision;
use App\PreRequisito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Sga\AreaDesempenio;
use App\Models\Sga\CompetenciaGenerica;
use App\Models\Sga\UnidadCompetencia;
use ReflectionClass;

class PlanesController extends Controller
{

    /**
     * DATOS GENERALES
     */


    public function emergencia()
    {
        $cursos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_cursos_capacidades_editables_u');
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $capacidades = PlanCapacidad::whereIn('curso_id', $cursos->pluck('id')->toArray())->get();

        $cursos->map(function ($c) use ($capacidades) {
            $c->tiene_competencia = !!$c->c->id;
            $c->capacidades = $capacidades->where('curso_id', $c->id);
            return $c;
        });

        return compact('cursos');
    }
    public function guardarEmergencia(Request $request)
    {
        $cursos = $request->all();
        foreach ($cursos as $curso) {
            $es_general = $curso['uc']['competencia_type_id'] == 1;
           
            if (!$curso['tiene_competencia'] && !!$curso['c']['descripcion']) {
                if ($es_general) {
                    $competencia = CompetenciaGenerica::create([
                        'descripcion' => $curso['c']['descripcion'],
                        'modelo_educativo_id' => 4,
                    ]);
                } else {
                    $area = AreaDesempenio::create([
                        'descripcion' => 'Area especifica X',
                        'plan_estudios_id' => $curso['plan']['id']
                    ]);
                    $competencia = CompetenciaEspecifica::create([
                        'descripcion' => $curso['c']['descripcion'],
                        'area_desempenio_id' => $area->id,
                    ]);
                }

                $unidad = UnidadCompetencia::create([
                    'descripcion' => $curso['uc']['descripcion'],
                    'competencia_id' => $competencia->id,
                    'competencia_type' => $curso['uc']['competencia_type_id'] == 1 ? 'App\Models\Sga\CompetenciaGenerica' : 'App\Models\Sga\CompetenciaEspecifica',
                    'codigo' => $curso['uc']['codigo'],
                ]);

                $curso_n = Curso::where('id', $curso['id'])->first();
                $curso_n->unidad_competencia_id = $unidad->id;
                $curso_n->save();

                foreach ($curso['capacidades'] as $capacidad) {
                    PlanCapacidad::create($capacidad);
                }
            }
            
            if ($curso['tiene_competencia'] && !!$curso['c']['descripcion']) {
                if ($es_general) {
                    $competencia = CompetenciaGenerica::find($curso['c']['id']);
                    $competencia->update([
                        'descripcion' => $curso['c']['descripcion']
                    ]);
                } else {
                    $competencia = CompetenciaEspecifica::find($curso['c']['id']);
                    $competencia->update([
                        'descripcion' => $curso['c']['descripcion']
                    ]);
                }

                $unidad = UnidadCompetencia::find($curso['uc']['id']);
                $unidad->update([
                    'descripcion' => $curso['uc']['descripcion'],
                    'codigo' => $curso['uc']['codigo'],
                ]);

                $curso_n = Curso::where('id', $curso['id'])->first();
                $curso_n->capacidades()->delete();

                foreach ($curso['capacidades'] as $capacidad) {
                    PlanCapacidad::create($capacidad);
                }
            }
        }
    }

    /**
     * Obtiene datos generales
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerDatosGenerales($plan)
    {
        $plan = PlanEstudio::with('controldocumentos', 'controlcambios', 'comisionactualizacion')->findOrFail($plan);
        $this->authorizeForUser(user(), 'edit', $plan);
        $plan = [
            'denominacion' => $plan->denominacion,
            'codigo' => $plan->codigo,
            'resolucion_aprobacion' => $plan->resolucion_aprobacion,
            'creacion' => $plan->creacion,
            'resoluciones_aprobacion' => $this->convierteModelosAObjeto($plan->resoluciones),
            'control_documentos' => $this->convierteModelosAObjeto($plan->controldocumentos),
            'control_cambios' => $this->convierteModelosAObjeto($plan->controlcambios),
            'comision_actualizacion' => $this->convierteModelosAObjeto($plan->comisionactualizacion),
            /**
         * 'bases_legales' => $this->convierteModelosAObjeto($plan->baseslegales),
         * 'mision' => $this->convierteModeloAObjeto(collect($plan->mision)),
         * 'vision' => $this->convierteModeloAObjeto(collect($plan->vision)),
         * 'justificacion' => $plan->justificacion,
         * 'fundamentacion_carrera' => $plan->fundamentacion_carrera,
         * 'objetivos_educacionales' => $this->convierteModelosAObjeto($plan->objetivos)
         * **/
        ];
        return compact('plan');
    }

    /**
     * Guarda datos generales
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function guardarDatosGenerales($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);
        $data = $request->all();
        $plan->update($request->only(['denominacion', 'resolucion_aprobacion', 'creacion']));
        $this->guardarDetallesRelacionados($plan, $data, 'resoluciones', 'resoluciones_aprobacion', ['descripcion']);
        $this->guardarDetallesRelacionados($plan, $data, 'controldocumentos', 'control_documentos', ['accion', 'cargo', 'nombre', 'fecha']);
        $this->guardarDetallesRelacionados($plan, $data, 'controlcambios', 'control_cambios', ['version', 'aprobo', 'fecha_aprobacion', 'descripcion', 'instrumento']);
        $this->guardarDetallesRelacionados($plan, $data, 'comisionactualizacion', 'comision_actualizacion', ['cargo', 'nombre', 'vinculacion']);
    }


    /**
     * Guarda datos generales
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function guardarSumillas($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);

        $p = $request->get('plan');

        foreach ($request->get('cursos') as $curso) {
            $c = Curso::whereId($curso['id'])->firstOrFail();

            $c->update([
                'resumen' => decode($curso['resumen'])
            ]);
            $c->problemas()->delete();
            foreach ($curso['problemas'] as $problema) {
                $c->problemas()->create([
                    'descripcion' => decode($problema['descripcion'])
                ]);
            }
        }
    }


    /**
     * DESCRIPCION DE LA CARRERA
     */

    /**
     * Obtiene descripcion de la carrera
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerDescripcionCarrera($plan)
    {
        $plan = PlanEstudio::with('baseslegales', 'mision', 'vision')->findOrFail($plan);
        $this->authorizeForUser(user(), 'edit', $plan);
        $plan = [
            'bases_legales' => $this->convierteModelosAObjeto($plan->baseslegales),
            'mision' => $this->convierteModeloAObjeto(collect($plan->mision)),
            'vision' => $this->convierteModeloAObjeto(collect($plan->vision)),
            'justificacion' => $plan->justificacion
        ];
        return compact('plan');
    }

    /**
     * Guarda descripcion de la carrera
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function guardarDescripcionCarrera($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);

        $this->guardarDetallesRelacionados($plan, $request->all(), 'baseslegales', 'bases_legales', ['nombre']);
        $mision_original = $plan->mision;
        $vision_original = $plan->vision;

        $data_mision = $request->get('mision');
        $data_mision['descripcion_mision'] = decode($data_mision['descripcion_mision']);
        $mision = Mision::create($data_mision);

        $data_vision = $request->get('vision');
        $data_vision['descripcion_vision'] = decode($data_vision['descripcion_vision']);
        $vision = Vision::create($data_vision);

        $data = $request->only(['justificacion']);
        $data['misionf_id'] = $mision->id;
        $data['visionf_id'] = $vision->id;
        $plan->update($data);

        if ($mision_original)
            $mision_original->delete();
        if ($vision_original)
            $vision_original->delete();
    }

    /**
     * ESTUDIO DE LA DEMANDA SOCIAL
     */

    /**
     * Obtiene demanda social
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerEstudioDemanda($plan)
    {
        $plan = PlanEstudio::with('estudio_demanda')->findOrFail($plan);
        $this->authorizeForUser(user(), 'edit', $plan);
        $plan = [
            'estudio_demanda' => $this->convierteModeloAObjeto(collect($plan->estudio_demanda)),
        ];
        return compact('plan');
    }

    /**
     * Guarda demanda social
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function guardarEstudioDemanda($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);
        $plan->estudio_demanda()->delete();

        $data = $request->get('estudio_demanda');
        foreach ($data as $key => $columna) {
            $data[$key] = decode($columna);
            //  $data[$key] = ($columna);
        }
        $plan->estudio_demanda()->create($data);
    }

    /**
     * Modelo educativo
     */

    /**
     * Obtiene demanda social
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerModeloEducativo($plan)
    {
        $plan = PlanEstudio::with('competenciasacademicas', 'objetivos')->findOrFail($plan);
        $this->authorizeForUser(user(), 'edit', $plan);
        $plan = [
            'fundamentacion_carrera' => $plan->fundamentacion_carrera,
            'objetivos_educacionales' => $this->convierteModelosAObjeto($plan->objetivos),
            'competencias_academicas' => $this->convierteModelosAObjeto($plan->competenciasacademicas),
            'requisitos_ingreso' => $plan->requisitos_ingreso,
        ];
        return compact('plan');
    }

    /**
     * Guarda modelo educativo
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function guardarModeloEducativo($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);
        $plan->update($request->only(['fundamentacion_carrera', 'requisitos_ingreso']));
        $this->guardarDetallesRelacionados($plan, $request->all(), 'competenciasacademicas', 'competencias_academicas', ['descripcion']);
        $this->guardarDetallesRelacionados($plan, $request->all(), 'objetivos', 'objetivos_educacionales', ['descripcion']);
    }
    /**
     * Perfil de egreso
     */

    /**
     * Obtiene perfil de egreso
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerPerfilEgreso($plan)
    {
        $plan = PlanEstudio::with('competenciasacademicas', 'objetivos')->findOrFail($plan);
        $this->authorizeForUser(user(), 'edit', $plan);
        $areas = $plan->areasdesempenio()->with('competenciasespecificas', 'competenciasespecificas.unidadescompetenciasespecificas')->get();
        $areas = $this->convierteModelosAObjeto($areas);
        $areas->map(function ($a) {
            if (!is_array($a->competenciasespecificas)) {
                $a->competenciasespecificas = [];
                return;
            }
            collect($a->competenciasespecificas)->map(function ($c) {
                if (!is_array($c->unidadescompetenciasespecificas)) {
                    $c->unidadescompetenciasespecificas = [];
                }
            });
        });
        $plan = [
            'areas_desempenio' => $areas
        ];
        return compact('plan');
    }

    /**
     * Guarda perfil de egreso
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function guardarPerfilEgreso($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);
        $areas = $request->get('areas_desempenio');

        $this->guardarAreas($plan, $areas);
    }


    /**
     * CURSOS
     */

    /**
     * Obtiene perfil de egreso
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerCursos($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'edit', $plan);

        $handle = DB::connection('sqlsrv')->getPdo();
        $handle->exec('SET QUOTED_IDENTIFIER ON');
        $handle->exec('SET ANSI_WARNINGS ON');
        $handle->exec('SET ANSI_PADDING ON');
        $handle->exec('SET ANSI_NULLS ON');
        $handle->exec('SET CONCAT_NULL_YIELDS_NULL ON');

        $plan->cursos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_escuela_listar_cursos ?', [$plan->id]);

        $cursos = $this->convierteConsultaAObjeto($plan->cursos);
        $cursos->map(function ($c) {
            $c->requisitos = collect(explode(',', $c->requisitos));
            return $c;
        });
        $cursos->map(function ($c) {
            if (count($c->requisitos) === 1 && $c->requisitos->first() === "") {
                $c->requisitos = [];
            } else {
                $c->requisitos = $c->requisitos->map(function ($r) {
                    return $r = (int)$r;
                });
            }

            return $c;
        });
        $plan = [
            'cursos' => $cursos
        ];
        $codigo = 1;
        return compact('plan', 'codigo');
    }

    /**
     * Guarda perfil de egreso
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function guardarCurso($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);
        $curso = $request->all();
        $ciclo = Ciclo::where('Ciclo', trim($curso['ciclo']))->firstOrFail();

        $c = $plan->cursos()->create([
            'Escuela' => $plan->escuela->escuela_id,
            'Curricula' => $plan->curricula,
            'Curso' => $plan->escuela->escuela_id . $plan->curricula . $ciclo->Numero . $curso['codigo'],
            'codigo' => $plan->escuela->escuela_id . $plan->curricula . $ciclo->Numero . $curso['codigo'],
            'Mascara' => $curso['codigo'],
            'Nombre' => decode($curso['nombre']),
            'TipoCurso' => $curso['tipo'],
            'Ciclo' => $curso['ciclo'],
            'DepartamentoAcademico' => $curso['departamento_academico'],
            'NumeroCreditos' => $curso['horas_teoria'] + round($curso['horas_practica'] / 2),
            'HorasTeoria' => $curso['horas_teoria'],
            'HorasPractica' => $curso['horas_practica'],
            'CreditosAprobados' => $curso['creditos_aprobados']
        ]);
        $c->prerequisitos()->delete();
        foreach ($curso['requisitos'] as $requisito) {
            $curso_requisito = Curso::whereId($requisito)->firstOrFail();
            PreRequisito::create([
                'Escuela' => $curso_requisito->Escuela,
                'Curricula' => $curso_requisito->Curricula,
                'CursoPre' => $curso_requisito->Curso,
                'Curso' => $c->codigo
            ]);
        }
    }

    public function eliminarCurso($plan, $curso, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);
        $curso = $plan->cursos()->where('id', $curso)->firstOrFail();
       // dd($curso);
        if ($curso) {
            
            $curso->delete();
        }
    }

    public function editarCurso($plan, $curso, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);
        $c = $plan->cursos()->where('id', $curso)->firstOrFail();
        $codigo = $c->Curso;
        $datos = $request->all();
        if ($c) {
            $ciclo = Ciclo::where('Ciclo', trim($datos['ciclo']))->firstOrFail();

            $c->update([
                'Nombre' => decode($datos['nombre']),
                'TipoCurso' => $datos['tipo'],
                //  'Ciclo' => $datos['ciclo'],
                //    'Curso' => $plan->escuela->escuela_id . $plan->curricula . $ciclo->Numero . $datos['numero'],
                //  'codigo' => $plan->escuela->escuela_id . $plan->curricula . $ciclo->Numero . $datos['numero'],
                //   'Mascara' => $datos['numero'],
                'DepartamentoAcademico' => $datos['departamento_academico'],
                'NumeroCreditos' => $datos['horas_teoria'] + round($datos['horas_practica'] / 2),
                'HorasTeoria' => $datos['horas_teoria'],
                'HorasPractica' => $datos['horas_practica'],
                'HorasLaboratorio' => $datos['horas_laboratorio'],
                'CreditosAprobados' => $datos['creditos_aprobados']
            ]);
            $c->prerequisitos()->delete();
            foreach ($datos['requisitos'] as $requisito) {
                $curso_requisito = Curso::whereId($requisito)->firstOrFail();
                PreRequisito::create([
                    'Escuela' => $curso_requisito->Escuela,
                    'Curricula' => $curso_requisito->Curricula,
                    'CursoPre' => $curso_requisito->Curso,
                    'Curso' => $codigo
                ]);
            }
        }
    }


    /*
    EQUIVALENCIAS
    */

    public function obtenerEquivalencias($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'edit', $plan);
        $curricula_equivalente = $request->get('curricula_equivalente');

        $cursos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_escuela_equivalencias_listar_cursos ?,?', [$plan->escuela_id, $plan->curricula]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $cursos_equivalentes = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_escuela_equivalencias_listar_cursos ?,?', [$plan->escuela_id, $curricula_equivalente]);
        $cursos_equivalentes = $this->convierteConsultaAObjeto($cursos_equivalentes);

        $equivalencias = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_escuela_equivalencias_listar_equivalencias ?,?,?', [$plan->escuela_id, $plan->curricula, $curricula_equivalente]);
        $equivalencias = $this->convierteConsultaAObjeto($equivalencias);

        return compact('plan', 'curricula_equivalente', 'cursos', 'cursos_equivalentes', 'equivalencias');
    }

    public function guardarEquivalencia($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);

        $curso = Curso::whereId($request->get('curso_id'))->firstOrFail();
        $curso_equivalente = Curso::whereId($request->get('curso_equivalente_id'))->firstOrFail();

        $equivalencias = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_escuela_equivalencias_listar_equivalencias ?,?,?', [$plan->escuela_id, $plan->curricula, $curso_equivalente->Curricula]);
        $equivalencias = $this->convierteConsultaAObjeto($equivalencias);

        EquivalenciaSimple::create([
            'Escuela' => $curso->Escuela,
            'Curricula' => $curso->Curricula,
            'Curso' => $curso->Curso,
            'CurriculaEquivalente' => $curso_equivalente->Curricula,
            'CursoEquivalente' => $curso_equivalente->Curso
        ]);

        return compact('equivalencias');
    }
    public function eliminarEquivalencia($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);

        $curso = Curso::whereId($request->get('curso_id'))->firstOrFail();
        $curso_equivalente = Curso::whereId($request->get('curso_equivalente_id'))->firstOrFail();

        $equivalencias = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_escuela_equivalencias_listar_equivalencias ?,?,?', [$plan->escuela_id, $plan->curricula, $curso_equivalente->Curricula]);
        $equivalencias = $this->convierteConsultaAObjeto($equivalencias);

        EquivalenciaSimple::where([
            'Escuela' => $curso->Escuela,
            'Curricula' => $curso->Curricula,
            'Curso' => $curso->Curso,
            'CurriculaEquivalente' => $curso_equivalente->Curricula,
            'CursoEquivalente' => $curso_equivalente->Curso
        ])->delete();

        return compact('equivalencias');
    }

    /**
     * Código de escuela tal como lo usan tablas/procs en SQL Server (p. ej. dos dígitos con cero a la izquierda).
     */
    protected function escuelaIdFormateadaPlan(PlanEstudio $plan): string
    {
        return sprintf('%02d', $plan->escuela_id);
    }

    /**
     * Equivalencias dobles (un curso del plan equivale a dos cursos de la otra currícula).
     */
    public function obtenerEquivalenciasDobles($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'edit', $plan);
        $curricula_equivalente = $request->get('curricula_equivalente');

        $escuela = $this->escuelaIdFormateadaPlan($plan);

        $cursos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_escuela_equivalencias_listar_cursos ?,?', [$escuela, $plan->curricula]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $cursos_equivalentes = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_escuela_equivalencias_listar_cursos ?,?', [$escuela, $curricula_equivalente]);
        $cursos_equivalentes = $this->convierteConsultaAObjeto($cursos_equivalentes);

        $equivalencias = $this->listarEquivalenciasDoblesParaPlan($plan, $curricula_equivalente);

        return compact('plan', 'curricula_equivalente', 'cursos', 'cursos_equivalentes', 'equivalencias');
    }

    public function guardarEquivalenciaDoble($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'edit', $plan);

        $this->validate($request, [
            'curso_id' => 'required',
            'curso_equivalente_id_1' => 'required',
            'curso_equivalente_id_2' => 'required',
            'curricula_equivalente' => 'required',
        ]);

        $curso = Curso::where('id', $request->get('curso_id'))->firstOrFail();
        $eq1 = Curso::where('id', $request->get('curso_equivalente_id_1'))->firstOrFail();
        $eq2 = Curso::where('id', $request->get('curso_equivalente_id_2'))->firstOrFail();

        $escuelaPlan = $this->escuelaIdFormateadaPlan($plan);

        if ((string) $curso->Escuela !== $escuelaPlan || $curso->Curricula != $plan->curricula) {
            abort(422, 'El curso del plan no corresponde a la currícula del plan.');
        }
        if ((string) $eq1->Escuela !== $escuelaPlan || (string) $eq2->Escuela !== $escuelaPlan) {
            abort(422, 'Los cursos equivalentes deben pertenecer a la misma escuela.');
        }
        if ($eq1->id == $eq2->id) {
            abort(422, 'Debe seleccionar dos cursos distintos.');
        }

        $curricula_equivalente = $request->get('curricula_equivalente');
        if ($eq1->Curricula != $curricula_equivalente || $eq2->Curricula != $curricula_equivalente) {
            abort(422, 'Ambos cursos equivalentes deben pertenecer a la currícula equivalente seleccionada.');
        }

        $exists = EquivalenciaDoble::where([
            'Escuela' => $escuelaPlan,
            'Curricula' => $curso->Curricula,
            'Curso' => $curso->Curso,
        ])->exists();

        if ($exists) {
            abort(422, 'Este curso del plan ya tiene una equivalencia doble registrada.');
        }

        EquivalenciaDoble::create([
            'Escuela' => $escuelaPlan,
            'Curricula' => $curso->Curricula,
            'Curso' => $curso->Curso,
            'CurriculaDos1' => $eq1->Curricula,
            'CursoDos1' => $eq1->Curso,
            'CurriculaDos2' => $eq2->Curricula,
            'CursoDos2' => $eq2->Curso,
        ]);

        $equivalencias = $this->listarEquivalenciasDoblesParaPlan($plan, $curricula_equivalente);

        return compact('equivalencias');
    }

    public function eliminarEquivalenciaDoble($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'edit', $plan);

        $curso = Curso::where('id', $request->get('curso_id'))->firstOrFail();
        $eq1 = Curso::where('id', $request->get('curso_equivalente_id_1'))->firstOrFail();
        $eq2 = Curso::where('id', $request->get('curso_equivalente_id_2'))->firstOrFail();

        EquivalenciaDoble::where('Escuela', $this->escuelaIdFormateadaPlan($plan))
            ->where('Curricula', $curso->Curricula)
            ->where('Curso', $curso->Curso)
            ->where(function ($q) use ($eq1, $eq2) {
                $q->where(function ($q2) use ($eq1, $eq2) {
                    $q2->where('CurriculaDos1', $eq1->Curricula)->where('CursoDos1', $eq1->Curso)
                        ->where('CurriculaDos2', $eq2->Curricula)->where('CursoDos2', $eq2->Curso);
                })->orWhere(function ($q2) use ($eq1, $eq2) {
                    $q2->where('CurriculaDos1', $eq2->Curricula)->where('CursoDos1', $eq2->Curso)
                        ->where('CurriculaDos2', $eq1->Curricula)->where('CursoDos2', $eq1->Curso);
                });
            })
            ->delete();

        $curricula_equivalente = $request->get('curricula_equivalente');
        $equivalencias = $this->listarEquivalenciasDoblesParaPlan($plan, $curricula_equivalente);

        return compact('equivalencias');
    }

    /**
     * @param  \App\Models\Sga\PlanEstudio  $plan
     * @param  string|null  $curricula_equivalente
     * @return \Illuminate\Support\Collection
     */
    protected function listarEquivalenciasDoblesParaPlan($plan, $curricula_equivalente)
    {
        $curEqNorm = trim((string) ($curricula_equivalente ?? ''));
        if ($curEqNorm === '') {
            return collect();
        }

        $rows = EquivalenciaDoble::where('Escuela', $this->escuelaIdFormateadaPlan($plan))
            ->where('Curricula', $plan->curricula)
            ->get();

        return $rows->map(function ($row) use ($curEqNorm) {
            $cursoPlan = Curso::where('Escuela', $row->Escuela)->where('Curricula', $row->Curricula)->where('Curso', $row->Curso)->first();
            $c1 = Curso::where('Escuela', $row->Escuela)->where('Curricula', $row->CurriculaDos1)->where('Curso', $row->CursoDos1)->first();
            $c2 = Curso::where('Escuela', $row->Escuela)->where('Curricula', $row->CurriculaDos2)->where('Curso', $row->CursoDos2)->first();
            if (!$cursoPlan || !$c1 || !$c2) {
                return null;
            }

            $c1Eq = trim((string) $c1->Curricula);
            $c2Eq = trim((string) $c2->Curricula);
            if ($c1Eq !== $curEqNorm || $c2Eq !== $curEqNorm) {
                return null;
            }

            return (object) [
                'curso_id' => (int) $cursoPlan->id,
                'curso_equivalente_id_1' => (int) $c1->id,
                'curso_equivalente_id_2' => (int) $c2->id,
            ];
        })->filter()->values();
    }

    /**
     * AREAS DE FORMACION GENERAL
     */

    /**
     * Obtiene perfil de egreso
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerAreaGeneral($plan)
    {
        $plan = PlanEstudio::with(['cursos' => function ($q) {
            $q->select('id', 'Nombre as nombre', 'codigo', 'Curso as codigo_original', 'Ciclo', 'plan_estudios_id', 'unidad_competencia_id');
        }, 'cursos.ciclo', 'cursos.capacidades'])->findOrFail($plan);

        $this->authorizeForUser(user(), 'edit', $plan);

        $plan->cursos->sortBy('ciclo.Numero');
        $plan->cursos->map(function ($curso) {
            $curso->competencia = '';
            return $curso;
        });
        $competencias = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_escuela_obtener_competencias ?', [$plan->id]);
        $competencias = $this->convierteConsultaAObjeto($competencias);
        $cursos = $this->convierteModelosAObjeto($plan->cursos);
        $cursos->map(function ($curso) {
            if (!is_array($curso->capacidades)) {
                $curso->capacidades = [];
                return $curso;
            }
        });
        $plan = [
            'cursos' => $cursos
        ];

        return compact('plan', 'competencias');
    }

    /**
     * Guarda perfil de egreso
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function guardarAreaGeneral($plan, Request $request)
    {
        $plan = PlanEstudio::with('cursos')->findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);
        $cursos = $request->get('cursos');
        foreach ($cursos as $c) {
            $curso = $plan->cursos->whereLoose('id', $c['id'])->first();
            $curso->update([
                'unidad_competencia_id' => $c['unidad_competencia_id'] ? $c['unidad_competencia_id'] : null
            ]);
            foreach ($c['capacidades'] as $capacidad) {
                if (isset($capacidad['id'])) {
                    $capa = PlanCapacidad::where('id', $capacidad['id'])->first();
                    if ($capacidad['eliminar']) {
                        $capa->delete();
                        continue;
                    }

                    $capa->update([
                        'nombre' => decode($capacidad['nombre'])    
                    ]);
                } else {
                    $curso->capacidades()->create([
                        'nombre' => decode($capacidad['nombre'])
                    ]);
                }
            }
        }
    }

    /**
     * PLAN DE ESTUDIOS
     */

    /**
     * Obtiene plan de estudios
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerPlanEstudios($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);

        $handle = DB::connection('sqlsrv')->getPdo();
        $handle->exec('SET QUOTED_IDENTIFIER ON');
        $handle->exec('SET ANSI_WARNINGS ON');
        $handle->exec('SET ANSI_PADDING ON');
        $handle->exec('SET ANSI_NULLS ON');
        $handle->exec('SET CONCAT_NULL_YIELDS_NULL ON');


        $this->authorizeForUser(user(), 'edit', $plan);
        $plan->cursos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_escuela_listar_cursos ?', [$plan->id]);
        $plan = [
            'cursos' => $this->convierteConsultaAObjeto($plan->cursos)
        ];
        $areas = CursoAreaFormativa::get();
        $areas = $this->convierteModelosAObjeto($areas);

        return compact('plan', 'areas');
    }

    /**
     * Guarda plan de estudios
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function guardarPlanEstudios($plan, Request $request)
    {
        $plan = PlanEstudio::with('cursos')->findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);
        $cursos = $request->get('cursos');
        foreach ($cursos as $c) {
            $curso = $plan->cursos->whereLoose('id', $c['id'])->first();
            $curso->update([
                'curso_area_formativa_id' => !!$c['curso_area_formativa_id'] ? $c['curso_area_formativa_id'] : null,
                'investigacion' => $c['componente'] == 'investigacion' ? 1 : 0,
                'ciudadania' => $c['componente'] == 'ciudadania' ? 1 : 0,
                'responsabilidad' => $c['componente'] == 'responsabilidad' ? 1 : 0,
                'experienciapre' => $c['componente'] == 'experienciapre' ? 1 : 0
            ]);
        }
    }

    /**
     * PERFIL DOCENTE
     */

    /**
     * Obtiene perfil docente
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerPerfilDocente($plan)
    {
        $plan = PlanEstudio::with('perfildocente')->findOrFail($plan);

        $this->authorizeForUser(user(), 'edit', $plan);

        $plan = [
            'perfil_docente' => $this->convierteModelosAObjeto($plan->perfildocente)
        ];

        return compact('plan');
    }

    /**
     * Guarda perfil de egreso
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function guardarPerfilDocente($plan, Request $request)
    {
        $plan = PlanEstudio::with('cursos')->findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);

        $this->guardarDetallesRelacionados($plan, $request->all(), 'perfildocente', 'perfil_docente', ['descripcion']);
    }
    /**
     * IMPLEMENTACION CURRICULO
     */

    /**
     * Obtiene implemetnacion
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerImplementacionCurriculo($plan)
    {
        $plan = PlanEstudio::with(
            'certificacionprogresiva',
            'lineasinvestigacion',
            'vinculaciones.proyectos.actividades_rsu',
            'vinculaciones.proyectos.actividades_investigacion',
            'vinculaciones.proyectos.asignaturas_integradas'
        )->findOrFail($plan);

        $this->authorizeForUser(user(), 'edit', $plan);

        $plan = [
            'practicas_pre' => $plan->practicas_pre,
            'lineamientos_metodologicos' => $plan->lineamientos_metodologicos,
            'lineas_investigacion' => $this->convierteModelosAObjeto($plan->lineasinvestigacion),
            'certificaciones' => $this->convierteModelosAObjeto($plan->certificacionprogresiva),
            'vinculaciones' => $this->convierteModelosAObjeto($plan->vinculaciones)
        ];

        return compact('plan');
    }

    /**
     * Guarda perfil de egreso
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function guardarImplementacionCurriculo($plan, Request $request)
    {
        $plan = PlanEstudio::with('cursos')->findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);

        $plan->update($request->only(['practicas_pre', 'lineamientos_metodologicos']));
        $this->guardarDetallesRelacionados($plan, $request->all(), 'lineasinvestigacion', 'lineas_investigacion', ['linea', 'definicion', 'objetivos']);
        $this->guardarDetallesRelacionados($plan, $request->all(), 'certificacionprogresiva', 'certificaciones', ['requisitos', 'denominacioncertificado', 'periodoevaluacion', 'unidadresponsable']);

        $plan->vinculaciones()->delete();

        foreach ($request->get('vinculaciones') as $vinculacion) {
            $v = $plan->vinculaciones()->create(['programa' => decode($vinculacion['programa'])]);
            foreach ($vinculacion['proyectos'] as $proyecto) {
                $p = $v->proyectos()->create(['nombre' => decode($proyecto['nombre'])]);
                foreach ($proyecto['actividades_rsu'] as $rsu) {
                    $p->actividades_rsu()->create(['descripcion' => decode($rsu['descripcion'])]);
                }
                foreach ($proyecto['actividades_investigacion'] as $investigacion) {
                    $p->actividades_investigacion()->create(['descripcion' => decode($investigacion['descripcion'])]);
                }
                foreach ($proyecto['asignaturas_integradas'] as $asignatura) {
                    $p->asignaturas_integradas()->create(['descripcion' => decode($asignatura['descripcion'])]);
                }
            }
        }
    }

    /**
     * 11. GRADUACION Y TITULACIÓN
     */
    /**
     * Obtiene graduación y titulación
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerGraduacion($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);

        $this->authorizeForUser(user(), 'edit', $plan);

        $plan = [
            'eval_fin_carrera' => $plan->eval_fin_carrera,
            'requisitos_egreso' => $plan->requisitos_egreso,
            'requisitos_bachiller' => $plan->requisitos_bachiller,
            'requisitos_titulo' => $plan->requisitos_titulo
        ];

        return compact('plan');
    }

    public function guardarGraduacion($plan, Request $request)
    {
        $plan = PlanEstudio::with('cursos')->findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);

        $plan->update($request->only(['eval_fin_carrera', 'requisitos_egreso', 'requisitos_bachiller', 'requisitos_titulo']));
    }

    /**
     * 12. RECURSOS
     */
    /**
     * Obtiene recursos
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerRecursos($plan)
    {
        $plan = PlanEstudio::with('personaldirectivo', 'recursosdidacticos', 'tipo_ambiente.infraestructura.mobiliario', 'tipo_ambiente.infraestructura.equipamiento')->findOrFail($plan);

        $this->authorizeForUser(user(), 'edit', $plan);

        // $plan->plandocentes = $plan->plandocentes()->select('Trabajador.NombreCompleto', 'Trabajador.Grado', 'Trabajador.Condicion')->with('grado')->get();
        $docentes_en_plan = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_listar_docentes ?', [$plan->id]);
        $docentes_en_plan = $this->convierteConsultaAObjeto($docentes_en_plan);

        $plan->nombrados = $docentes_en_plan->whereLoose('condicion', '01')->values();
        $plan->contratados = $docentes_en_plan->whereLoose('condicion', '02')->values();

        $cargos = collect(['DECANO', 'DIRECTOR DE DEPARTAMENTO ACADÉMICO', 'DIRECTOR DE ESCUELA']);
        $cargos = $this->convierteModeloAObjeto($cargos);

        $grados = collect(['BACHILLER', 'MAGISTER', 'DOCTOR']);
        $grados = $this->convierteModeloAObjeto($grados);

        $condiciones = collect(['TITULAR', 'ENCARGADO']);
        $condiciones = $this->convierteModeloAObjeto($condiciones);

        $docentes = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_escuela_listar_docentes ?', [$plan->escuela_id]);
        $docentes = $this->convierteConsultaAObjeto($docentes);

        $docentes = collect([
            'todos' => $docentes,
            'nombrados' => $docentes->whereLoose('condicion', '01'),
            'contratados' => $docentes->whereLoose('condicion', '02')
        ]);

        $plan = [
            'personal_directivo' => $this->convierteModelosAObjeto($plan->personaldirectivo),
            'nombrados' => $plan->nombrados,
            'contratados' => $plan->contratados,
            'tipos_ambiente' => $this->convierteModelosAObjeto($plan->tipo_ambiente),
            'recursos_didacticos' => $this->convierteModelosAObjeto($plan->recursosdidacticos)
        ];

        return compact('plan', 'cargos', 'grados', 'condiciones', 'docentes');
    }

    public function guardarRecursos($plan, Request $request)
    {
        $plan = PlanEstudio::with('cursos')->findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);

        $this->guardarDetallesRelacionados($plan, $request->all(), 'personaldirectivo', 'personal_directivo', ['cargo', 'nombre_completo', 'ultimo_grado', 'condicion_cargo', 'fecha_inicio', 'fecha_termino']);
        $this->guardarDetallesRelacionados($plan, $request->all(), 'docentes', 'nombrados', ['Trabajador', 'titulo', 'especialidad'], true);
        $this->guardarDetallesRelacionados($plan, $request->all(), 'docentes', 'contratados', ['Trabajador', 'titulo', 'especialidad'], false);
        $this->guardarDetallesRelacionados($plan, $request->all(), 'recursosdidacticos', 'recursos_didacticos', ['descripcion', 'cantidad']);


        $tipos = $request->get('tipos_ambiente');

        foreach ($tipos as $tipo) {
            $t = TipoAmbiente::findOrFail($tipo['id']);
            $t->infraestructura()->delete();
            foreach ($tipo['infraestructura'] as $infraestructura) {
                $i = $t->infraestructura()->create([
                    'nombre' => $infraestructura['nombre'],
                    'cantidad' => $infraestructura['cantidad'],
                    'capacidad' => $infraestructura['capacidad']
                ]);
                $this->guardarDetallesRelacionados($i, $infraestructura, 'equipamiento', 'equipamiento', ['descripcion']);
                $this->guardarDetallesRelacionados($i, $infraestructura, 'mobiliario', 'mobiliario', ['descripcion']);
            }
        }
    }

    /**
     * 12. EVALUACIÓN DEL CURRÍCULO
     */
    /**
     * Obtiene recursos
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerCoherencia($plan)
    {
        $plan = PlanEstudio::with('personaldirectivo', 'recursosdidacticos', 'tipo_ambiente.infraestructura.mobiliario', 'tipo_ambiente.infraestructura.equipamiento')->findOrFail($plan);

        $this->authorizeForUser(user(), 'edit', $plan);

        list($competencias_genericas, $areas, $competencias_especificas, $cursos, $coherencias) = $this->prepararCoherencias($plan);

        $plan = [
            'cursos' => $this->convierteModelosAObjeto($cursos),
            'coherencias' => $coherencias,
            'competencias_genericas' => $this->convierteModelosAObjeto($competencias_genericas),
            'competencias_especificas_count' => $competencias_especificas->count(),
            'areas' => $this->convierteModelosAObjeto($areas),
            'competencias_especificas' => $this->convierteModelosAObjeto($competencias_especificas)
        ];

        return compact('plan');
    }

    public function guardarCoherencia($plan, Request $request)
    {
        $plan = PlanEstudio::with('cursos')->findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);

        $coherencias = collect($request->get('coherencias'));

        $coherencias = $coherencias->filter(function ($c) {
            return $c['calificacion'] != '';
        });

        $conteo_coherencias = collect();
        foreach ($plan->cursos as $curso) {
            $conteo_coherencias->push([
                'curso_id' => $curso->id,
                'curso' => $curso->Nombre,
                'count' => $coherencias->whereLoose('curso_id', $curso->id)->whereLoose('calificacion', 3)->count()
            ]);
        }
        $conteo_coherencias_malas = $conteo_coherencias->filter(function ($conteo) {
            return $conteo['count'] >= 2;
        });
        $conteo_coherencias = $conteo_coherencias->filter(function ($conteo) {
            return $conteo['count'] < 2;
        });


        EvaluacionCoherencia::whereIn('curso_id', $plan->cursos->pluck('id')->toArray())->delete();

        $coherencias = $coherencias->whereInLoose('curso_id', $conteo_coherencias->pluck('curso_id')->toArray());
        foreach ($coherencias as $coherencia) {
            //   EvaluacionCoherencia::create($coherencia);
            if ($coherencia['calificacion'] >= 0 && $coherencia['calificacion'] <= 3) {
                EvaluacionCoherencia::create($coherencia);
            }
        }

        if ($conteo_coherencias_malas->count() > 0) {
            return response([
                'mensaje' => 'Solo puede haber una calificación de 3 en cada curso, no se guardaron los siguientes cursos: ' . $conteo_coherencias_malas->pluck('curso')
            ], 200);
        }
    }
    /**
     * 12. EVALUACIÓN DEL CURRÍCULO
     */
    /**
     * Obtiene recursos
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerValoracion($plan)
    {
        $plan = PlanEstudio::with('personaldirectivo', 'recursosdidacticos', 'tipo_ambiente.infraestructura.mobiliario', 'tipo_ambiente.infraestructura.equipamiento')->findOrFail($plan);

        $this->authorizeForUser(user(), 'edit', $plan);
        list($grupos, $valoraciones) = $this->prepararValoraciones($plan);
        $plan = [
            'grupos' => $this->convierteModelosAObjeto($grupos),
            'valoraciones' => $valoraciones
        ];

        return compact('plan');
    }

    public function guardarValoracion($plan, Request $request)
    {
        $plan = PlanEstudio::with('cursos')->findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);
        $plan->valoraciones()->delete();

        $this->guardarDetallesRelacionados($plan, $request->all(), 'valoraciones', 'valoraciones', ['calificacion', 'observaciones', 'variable_id']);
    }



    /**
     * DIAGNÓSTICOS Y COMPETENCIAS
     */
    /**
     * Obtiene diagnósticos y competencias
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerDiagnostico($plan)
    {
        $plan = PlanEstudio::with('diagnosticocarrera', 'competenciasacademicas', 'comisionactualizacion')->findOrFail($plan);
        $this->authorizeForUser(user(), 'edit', $plan);
        $areas = $plan->areasdesempenio()->withCount('competenciasespecificas')
            ->with(['competenciasespecificas' => function ($q) {
                return $q->withCount('unidadescompetenciasespecificas');
            }, 'competenciasespecificas.unidadescompetenciasespecificas'])->get();
        $areas->each(function ($area) {
            return $area->longitud = $area->competenciasespecificas->sum('unidadescompetenciasespecificas_count');
        });
        $plan = [
            'diagnosticos_carrera' => $this->convierteModelosAObjeto($plan->diagnosticocarrera),
            'competencias_academicas' => $this->convierteModelosAObjeto($plan->competenciasacademicas),
            'requisitos_ingreso' => $plan->requisitos_ingreso,
            'areas_desempenio' => $this->convierteModelosAObjeto($areas)
        ];
        return compact('plan');
    }

    public function guardarDiagnostico($plan, Request $request)
    {
        $plan = PlanEstudio::with('cursos')->findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);

        $plan->update($request->only(['requisitos_ingreso']));
        $this->guardarDetallesRelacionados($plan, $request->all(), 'competenciasacademicas', 'competencias_academicas', ['descripcion']);
        $this->guardarDetallesRelacionados($plan, $request->all(), 'diagnosticocarrera', 'diagnosticos_carrera', ['titulo', 'fortalezas', 'debilidades', 'oportunidades', 'amenazas', 'tipo_foda', 'info_complementaria']);

        $areas = $request->get('areas_desempenio');

        $this->guardarAreas($plan, $areas);
    }

    /**
     * AREAS DE FORMACIÓN
     */
    /**
     * Obtiene areas de formación
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerAreasFormacion($plan)
    {
        $plan = PlanEstudio::with(['cursos' => function ($q) {
            $q->select('id', 'Nombre as nombre', 'codigo', 'Curso as codigo_original', 'Ciclo', 'plan_estudios_id', 'unidad_competencia_id');
        }, 'cursos.ciclo', 'cursos.capacidades'])->findOrFail($plan);

        $this->authorizeForUser(user(), 'edit', $plan);

        $plan->cursos->sortBy('ciclo.Numero');
        $plan->cursos->map(function ($curso) {
            $curso->competencia = '';
            return $curso;
        });
        $competencias = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_escuela_obtener_competencias ?', [$plan->id]);
        $competencias = $this->convierteConsultaAObjeto($competencias);

        $plan = [
            'cursos' => $this->convierteModelosAObjeto($plan->cursos)
        ];

        return compact('plan', 'competencias');
    }

    /**
     * ORGANIZACIÓN DEL PLAN DE ESTUDIOS
     */
    /**
     * Obtiene organizacion del plan de estudios
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerOrganizacion($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);

        $handle = DB::connection('sqlsrv')->getPdo();
        $handle->exec('SET QUOTED_IDENTIFIER ON');
        $handle->exec('SET ANSI_WARNINGS ON');
        $handle->exec('SET ANSI_PADDING ON');
        $handle->exec('SET ANSI_NULLS ON');
        $handle->exec('SET CONCAT_NULL_YIELDS_NULL ON');


        $this->authorizeForUser(user(), 'edit', $plan);
        $plan->cursos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_escuela_listar_cursos ?', [$plan->id]);
        $plan = [
            'cursos' => $this->convierteConsultaAObjeto($plan->cursos)
        ];
        $areas = CursoAreaFormativa::get();
        $areas = $this->convierteModelosAObjeto($areas);

        return compact('plan', 'areas');
    }

    public function guardarOrganizacion($plan, Request $request)
    {
        $plan = PlanEstudio::with('cursos')->findOrFail($plan);
        $this->authorizeForUser(user(), 'update', $plan);
        $cursos = $request->get('cursos');
        foreach ($cursos as $c) {
            $curso = $plan->cursos->whereLoose('id', $c['id'])->first();
            $curso->update([
                'curso_area_formativa_id' => !!$c['curso_area_formativa_id'] ? $c['curso_area_formativa_id'] : null,
                'investigacion' => $c['componente'] == 'investigacion' ? 1 : 0,
                'ciudadania' => $c['componente'] == 'ciudadania' ? 1 : 0,
                'responsabilidad' => $c['componente'] == 'responsabilidad' ? 1 : 0,
                'experienciapre' => $c['componente'] == 'experienciapre' ? 1 : 0
            ]);
        }
    }

    /**
     * SUMILLAS
     */
    /**
     * Obtiene sumillas
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerSumillas($plan)
    {
        $plan = PlanEstudio::with(['cursos' => function ($q) {
            $q->select('id', 'Nombre as nombre', 'codigo', 'Curso as codigo_original', 'Ciclo', 'plan_estudios_id', 'unidad_competencia_id', 'resumen');
        }, 'cursos.problemas'])->findOrFail($plan);

        $this->authorizeForUser(user(), 'edit', $plan);
        $plan = [
            'cursos' => $this->convierteModelosAObjeto($plan->cursos)
        ];

        return compact('plan');
    }


    /**
     * 6. PERFIL DOCENTE
     */
    /**
     * Obtiene perfil docente
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerPerfilDocente2($plan)
    {
        $plan = PlanEstudio::with('perfildocente', 'lineasinvestigacion')->findOrFail($plan);

        $this->authorizeForUser(user(), 'edit', $plan);

        $plan = [
            'perfil_docente' => $this->convierteModelosAObjeto($plan->perfildocente),
            'lineamientos_metodologicos' => $plan->lineamientos_metodologicos,
            'lineas_investigacion' => $this->convierteModelosAObjeto($plan->lineasinvestigacion),
        ];

        return compact('plan');
    }

    /**
     * 11. GRADUACION Y TITULACIÓN
     */
    /**
     * Obtiene graduación y titulación
     *
     * @param $plan
     * @return array
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function obtenerGradu2acion($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);

        $this->authorizeForUser(user(), 'edit', $plan);

        $plan = [
            'vinculo_ense_apren' => $plan->vinculo_ense_apren,
            'practicas_pre' => $plan->practicas_pre,
            'vinculo_formativo' => $plan->vinculo_formativo,
            'eval_fin_carrera' => $plan->eval_fin_carrera,
            'requisitos_egreso' => $plan->requisitos_egreso,
            'requisitos_bachiller' => $plan->requisitos_bachiller,
            'requisitos_titulo' => $plan->requisitos_titulo
        ];

        return compact('plan');
    }




    /**
     * OTROS
     */
    /**
     * Guarda relaciones
     *
     * @param $plan
     * @param $data
     * @param $relacion
     * @param $arreglo
     * @param $columnas
     */
    public function guardarDetallesRelacionados($plan, $data, $relacion, $arreglo, $columnas, $delete = true, $decode = true)
    {
        if ($delete) {
            $plan->$relacion()->delete();
        }
        foreach ($data[$arreglo] as $item) {
            $columnas_procesadas = collect();
            foreach ($columnas as $key => $columna) {
                $columnas_procesadas[$columna] = $decode ? decode($item[$columna]) : $item[$columna];
            }
            $plan->$relacion()->create($columnas_procesadas->toArray());
        }
    }

    public function learnMethodType($classname, $method)
    {
        $oReflectionClass = new ReflectionClass($classname);
        $method = $oReflectionClass->getMethod($method);
        $type = get_class($method->invoke($classname));
        return $type;
    }

    /**
     * @param $plan
     * @param $areas
     */
    private function guardarAreas($plan, $areas)
    {
        foreach ($areas as $a) {
            $a['descripcion'] = decode($a['descripcion']);
            if ($a['nuevo']) {
                $area = $plan->areasdesempenio()->create($a);
            }
            if (!$a['nuevo']) {
                $area = $plan->areasdesempenio()->where('id', $a['id'])->firstOrFail();
                $area->update($a);
                if ($a['eliminar']) {
                    $area->delete();
                }
            }
            if (isset($a['competenciasespecificas'])) {
                foreach ($a['competenciasespecificas'] as $c) {
                    $c['descripcion'] = decode($c['descripcion']);
                    if (isset($c['nuevo']) && $c['nuevo']) {
                        $competencia = $area->competenciasespecificas()->create($c);
                    }
                    if (isset($c['nuevo']) && !$c['nuevo']) {
                        $competencia = $area->competenciasespecificas()->findOrFail($c['id']);
                        $competencia->update($c);
                        if ($c['eliminar']) {
                            $competencia->delete();
                        }
                    }
                    if (isset($c['unidadescompetenciasespecificas'])) {
                        foreach ($c['unidadescompetenciasespecificas'] as $u) {
                            $u['codigo'] = decode($u['codigo']);
                            $u['descripcion'] = decode($u['descripcion']);
                            if (isset($u['nuevo']) && $u['nuevo']) {
                                $u['competencia_type'] = 'App\Models\Sga\CompetenciaEspecifica';
                                $unidad = $competencia->unidadescompetenciasespecificas()->create($u);
                            }
                            if (isset($u['nuevo']) && !$u['nuevo']) {
                                $unidad = $competencia->unidadescompetenciasespecificas()->findOrFail($u['id']);
                                $unidad->update($u);
                                if ($u['eliminar']) {
                                    $unidad->delete();
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    /**
     * @param $plan
     * @return array
     */
    public function prepararCoherencias($plan)
    {
        $competencias_genericas = $plan->modelo_educativo->competencias_genericas;
        $areas = $plan->areasdesempenio()->with('competenciasespecificas')->get();
        $competencias_especificas = CompetenciaEspecifica::whereIn('area_desempenio_id', $areas->pluck('id')->toArray())->get();
        $cursos = $plan->cursos()->select('id', 'Nombre as nombre_curso', 'Ciclo as ciclo')->orderBy('Curso')->get();
        $coherencias_genericas = EvaluacionCoherencia::whereIn('curso_id', $cursos->pluck('id')->toArray())
            ->whereIn('competencia_id', $competencias_genericas->pluck('id')->toArray())->where('competencia_type', 'App\Models\Sga\CompetenciaGenerica')->get();
        $coherencias_especificas = EvaluacionCoherencia::whereIn('curso_id', $cursos->pluck('id')->toArray())
            ->whereIn('competencia_id', $competencias_especificas->pluck('id')->toArray())->where('competencia_type', 'App\Models\Sga\CompetenciaEspecifica')->get();

        $coherencias = collect();
        foreach ($cursos as $curso) {
            $curso->coherencias_especificas = $coherencias_genericas->whereLoose('curso_id', $curso->id);
            foreach ($competencias_genericas as $competencia_generica) {
                $coherencias['G-' . $curso->id . '-' . $competencia_generica->id] = [
                    'curso_id' => $curso->id,
                    'competencia_id' => $competencia_generica->id,
                    'competencia_type' => 'App\Models\Sga\CompetenciaGenerica',
                    'calificacion' => ''
                ];
                $dato = $curso->coherencias_especificas->whereLoose('competencia_id', $competencia_generica->id)->first();
                if ($dato) {
                    $coherencias['G-' . $curso->id . '-' . $competencia_generica->id] = $dato;
                }
            }
            $curso->coherencias_especificas = $coherencias_especificas->whereLoose('curso_id', $curso->id);
            foreach ($areas as $area) {
                $coherencias_en_area = $curso->coherencias_especificas->whereInLoose('competencia_id', $area->competenciasespecificas->pluck('id')->toArray());
                foreach ($area->competenciasespecificas as $competencia_especifica) {
                    $coherencias['E-' . $curso->id . '-' . $competencia_especifica->id] = [
                        'curso_id' => $curso->id,
                        'competencia_id' => $competencia_especifica->id,
                        'competencia_type' => 'App\Models\Sga\CompetenciaEspecifica',
                        'calificacion' => ''
                    ];
                    $dato = $coherencias_en_area->whereLoose('competencia_id', $competencia_especifica->id)->first();
                    if ($dato) {
                        $coherencias['E-' . $curso->id . '-' . $competencia_especifica->id] = $dato;
                    }
                }
            }
        }
        return array($competencias_genericas, $areas, $competencias_especificas, $cursos, $coherencias);
    }

    /**
     * @param $plan
     * @return array
     */
    public function prepararValoraciones($plan)
    {
        $grupos = ValoracionGrupo::with('variables')->get();
        $variables = $grupos->pluck('variables')->flatten();
        $valoraciones = collect();

        $v = $plan->valoraciones;
        foreach ($variables as $variable) {
            $valoracion_encontrada = $v->whereLoose('variable_id', $variable->id)->first();
            $valoraciones[$variable->id] = [
                'calificacion' => $valoracion_encontrada ? $valoracion_encontrada->calificacion : '',
                'observaciones' => $valoracion_encontrada ? encode($valoracion_encontrada->observaciones) : '',
                'variable_id' => $variable->id
            ];
        }
        return array($grupos, $valoraciones);
    }
}
