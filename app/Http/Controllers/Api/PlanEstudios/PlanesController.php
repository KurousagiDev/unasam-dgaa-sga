<?php

namespace App\Http\Controllers\Api\PlanEstudios;

use App\Models\Sga\CursoAreaFormativa;
use App\Models\Sga\PlanEstudio;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;

class PlanesController extends Controller
{
    use AsignaVariables;

    /**
     * DATOS GENERALES
     */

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
            'bases_legales' => $this->convierteModelosAObjeto($plan->baseslegales),
            'mision' => $this->convierteModeloAObjeto(collect($plan->mision)),
            'vision' => $this->convierteModeloAObjeto(collect($plan->vision)),
            'justificacion' => $plan->justificacion,
            'fundamentacion_carrera' => $plan->fundamentacion_carrera,
            'objetivos_educacionales' => $this->convierteModelosAObjeto($plan->objetivos)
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
        $plan->update($request->only(['denominacion', 'resolucion_aprobacion', 'creacion', 'justificacion', 'fundamentacion_carrera']));
        $this->guardarDetallesRelacionados($plan, $data, 'resoluciones', 'resoluciones_aprobacion', ['descripcion']);
        $this->guardarDetallesRelacionados($plan, $data, 'controldocumentos', 'control_documentos', ['accion', 'cargo', 'nombre', 'fecha']);
        $this->guardarDetallesRelacionados($plan, $data, 'controlcambios', 'control_cambios', ['version', 'aprobo', 'fecha_aprobacion', 'descripcion', 'instrumento']);
        $this->guardarDetallesRelacionados($plan, $data, 'comisionactualizacion', 'comision_actualizacion', ['cargo', 'nombre', 'vinculacion']);
        $this->guardarDetallesRelacionados($plan, $data, 'baseslegales', 'bases_legales', ['nombre']);
        $this->guardarDetallesRelacionados($plan, $data, 'objetivos', 'objetivos_educacionales', ['descripcion']);

        dd($data['resoluciones_aprobacion']);

        $plan->resoluciones()->delete();
        foreach ($data['resoluciones_aprobacion'] as $resolucion) {
            $plan->resoluciones()->create([
                'descripcion' => utf8_decode($resolucion['descripcion'])
            ]);
        }

        $plan->controlcambios()->delete();
        foreach ($data['control_cambios'] as $controlcambio) {
            $plan->controlcambios()->create([
                'version' => utf8_decode($controlcambio['version']),
                'aprobo' => utf8_decode($controlcambio['aprobo']),
                'fecha_aprobacion' => $controlcambio['fecha_aprobacion'],
                'descripcion' => utf8_decode($controlcambio['descripcion']),
                'instrumento' => utf8_decode($controlcambio['instrumento'])
            ]);
        }

        $plan->denominacion = $data['denominacion'];
        $plan = [
            'denominacion' => $plan->denominacion,
            'codigo' => $plan->codigo,
            'resolucion_aprobacion' => $plan->resolucion_aprobacion,
            'creacion' => $plan->creacion,
            'resoluciones_aprobacion' => $this->convierteModelosAObjeto($plan->resoluciones),
            'control_documentos' => $this->convierteModelosAObjeto($plan->controldocumentos),
            'control_cambios' => $this->convierteModelosAObjeto($plan->controlcambios),
            'comision_actualizacion' => $this->convierteModelosAObjeto($plan->comisionactualizacion),
            'bases_legales' => $this->convierteModelosAObjeto($plan->baseslegales),
            'mision' => $this->convierteModeloAObjeto(collect($plan->mision)),
            'vision' => $this->convierteModeloAObjeto(collect($plan->vision)),
            'justificacion' => $plan->justificacion,
            'fundamentacion_carrera' => $plan->fundamentacion_carrera,
            'objetivos_educacionales' => $this->convierteModelosAObjeto($plan->objetivos)
        ];
        return;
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
    public function obtenerPerfilDocente($plan)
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
     * 7. GRADUACION Y TITULACIÓN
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
     * 8. RECURSOS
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
        $plan = PlanEstudio::with('personaldirectivo')->findOrFail($plan);

        $this->authorizeForUser(user(), 'edit', $plan);

        $plan->plandocentes = $plan->plandocentes()->select('Trabajador.NombreCompleto', 'Trabajador.Grado', 'Trabajador.Condicion')->with('grado')->get();
        $plan->nombrados = $plan->plandocentes->whereLoose('Condicion', '01');
        $plan->contratados = $plan->plandocentes->whereLoose('Condicion', '02');

        $cargos = collect(['DECANO', 'DIRECTOR DE DEPARTAMENTO ACADÉMICO', 'DIRECTOR DE ESCUELA']);
        $cargos = $this->convierteModeloAObjeto($cargos);

        $grados = collect(['BACHILLER', 'MAGISTER', 'DOCTOR']);
        $grados = $this->convierteModeloAObjeto($grados);

        $condiciones = collect(['TITULAR','ENCARGADO']);
        $condiciones = $this->convierteModeloAObjeto($condiciones);

        $docentes = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_escuela_listar_docentes ?', [$plan->escuela_id]);
        $docentes = $this->convierteConsultaAObjeto($docentes);

        $plan = [
            'personal_directivo' => $this->convierteModelosAObjeto($plan->personaldirectivo),
            'nombrados' => $this->convierteModelosAObjeto($plan->nombrados),
            'contratados' => $this->convierteModelosAObjeto($plan->contratados)
        ];

        return compact('plan', 'cargos', 'grados', 'condiciones', 'docentes');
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
    public function guardarDetallesRelacionados($plan, $data, $relacion, $arreglo, $columnas)
    {
        $plan->$relacion()->delete();
        foreach ($data[$arreglo] as $item) {
            $columnas_procesadas = collect();
            foreach ($columnas as $key => $columna) {
                $columnas_procesadas[$columna] = utf8_decode($item[$columna]);
            }
            $plan->$relacion()->create($columnas_procesadas->toArray());
        }
    }
}
