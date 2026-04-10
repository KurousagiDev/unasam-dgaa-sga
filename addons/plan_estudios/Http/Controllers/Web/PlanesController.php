<?php

namespace PlanEstudios\Http\Controllers\Web;

use App\Ciclo;
use App\DepartamentoAcademico;
use App\Escuela;
use App\Models\Sga\PlanEstudio;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use App\Http\Controllers\Controller;
use PDFMerger;

class PlanesController extends Controller
{
    use AsignaVariables;

    public function __construct()
    {
        //  $this->middleware('can:manage,escuela');
    }

    public function emergencia()
    {
        return view('plan_estudios::app.planes.emergencia');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(Request $request)
    {
        $grupo = $request->get('v');

        $grupos = PlanEstudio::distinct()->select('grupo_id')->orderBy('grupo_id','DESC')->pluck('grupo_id')->take(2)->toArray();
     
        if (!!$grupo){
            $grupos = [$grupo];
        }


        $planes = PlanEstudio::select('id', 'escuela_id', 'curricula', 'codigo', 'denominacion', 'grupo_id')
            ->whereIn('escuela_id', user()->escuelas()->pluck('escuelas.id')->toArray())
            ->whereIn('grupo_id', $grupos)
            ->with('escuela')->orderBy('id')->get();

        $planes = $planes->sortBy('escuela.nombre')->sortByDesc('id')->values();
        return view('plan_estudios::app.planes.index', compact('planes'));
    }

    /**
     * Show the form for creating   a new resource.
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     *
     * public function show($plan)
     * {
     * $plan = PlanEstudio::findOrFail($plan);
     * $this->authorizeForUser(user(), 'show', $plan);
     * $datos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_escuela_obtener_estadisticas ?', [$plan->id]);
     * $datos = $this->convierteConsultaAObjeto($datos)->first();
     * $escuelas = Escuela::where('activo', true)->get();
     * /*
     * TODO
     * Preparar para grupos de planes curriculares
     * Corregir el hard code >= 30
     *
     *
     * $planes = PlanEstudio::select('id', 'escuela_id', 'porcentaje')->where('id', '>=', 30)->get();
     * $escuelas->map(function ($escuela) use ($planes) {
     * $p = $planes->whereLoose('escuela_id', $escuela->id)->first();
     * $escuela->porcentaje = $p?$p->porcentaje:0;
     * $escuela->plan_id = $p?$p->id:0;
     * return $escuela;
     * });
     * $escuelas = $escuelas->sortByDesc('porcentaje');
     * return view('plan_estudios::app.planes.show', compact('plan', 'datos', 'escuelas'));
     * }
     */

    public function show($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);
        $plan->cursos = $plan->cursos()->orderBy('Curso')->get();
        $ciclos = Ciclo::OrderBy('Numero', 'ASC')->get();
        $docentes_en_plan = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_listar_docentes ?', [$plan->id]);
        $docentes_en_plan = $this->convierteConsultaAObjeto($docentes_en_plan);

        $plan->nombrados = $docentes_en_plan->whereLoose('condicion', '01')->values();
        $plan->contratados = $docentes_en_plan->whereLoose('condicion', '02')->values();

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_escuela_equivalencias ?,?,?', [$plan->escuela->escuela_id, $plan->curricula, 'B']));
        $cursos = $this->convierteConsultaAObjeto($cursos);
        $api = new \PlanEstudios\Http\Controllers\Api\PlanesController();


        list($competencias_genericas, $areas, $competencias_especificas, $cursos_coherencias, $coherencias) = $api->prepararCoherencias($plan);
        $datos_coherencias = compact('competencias_genericas', 'areas', 'competencias_especificas', 'cursos_coherencias', 'coherencias');

        list($grupos, $valoraciones) = $api->prepararValoraciones($plan);
        $datos_valoraciones = compact('grupos', 'valoraciones');
        //return view('plan_estudios::app.planes.show', compact('plan'));

        $curricula = $plan->escuela->curriculas()->where('Curricula', $plan->curricula)->firstOrFail();
        if (user()->administrador() && $request->has('pdf')) {
            return view('plan_estudios::app.planes.show', compact('plan', 'ciclos', 'cursos', 'datos_coherencias', 'datos_valoraciones', 'curricula'));
        }
        if ($request->has('download')) {
            return PDF::loadview('plan_estudios::app.planes.show', compact('plan', 'ciclos', 'cursos', 'datos_coherencias', 'datos_valoraciones', 'curricula'))
                ->setPaper('A4')->download('Plan 2020 - ' . $plan->escuela->nombre . '.pdf');
        }
        return PDF::loadview('plan_estudios::app.planes.show', compact('plan', 'ciclos', 'cursos', 'datos_coherencias', 'datos_valoraciones', 'curricula'))
            ->setPaper('A4')->stream('Plan 2020 - ' . $plan->escuela->nombre . '.pdf');
    }

    public function show_test($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);
        $plan->cursos = $plan->cursos()->orderBy('Curso')->get();
        $ciclos = Ciclo::OrderBy('Numero', 'ASC')->get();
        $docentes_en_plan = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_listar_docentes ?', [$plan->id]);
        $docentes_en_plan = $this->convierteConsultaAObjeto($docentes_en_plan);

        $plan->nombrados = $docentes_en_plan->whereLoose('condicion', '01')->values();
        $plan->contratados = $docentes_en_plan->whereLoose('condicion', '02')->values();

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_escuela_equivalencias ?,?,?', [$plan->escuela->escuela_id, $plan->curricula, 'B']));
        $cursos = $this->convierteConsultaAObjeto($cursos);
        $api = new \PlanEstudios\Http\Controllers\Api\PlanesController();


        list($competencias_genericas, $areas, $competencias_especificas, $cursos_coherencias, $coherencias) = $api->prepararCoherencias($plan);
        $datos_coherencias = compact('competencias_genericas', 'areas', 'competencias_especificas', 'cursos_coherencias', 'coherencias');

        list($grupos, $valoraciones) = $api->prepararValoraciones($plan);
        $datos_valoraciones = compact('grupos', 'valoraciones');
        //return view('plan_estudios::app.planes.show', compact('plan'));

        $curricula = $plan->escuela->curriculas()->where('Curricula', $plan->curricula)->firstOrFail();
        $pdf = new PDFMerger();
        $pdfs = collect();
        for ($i = 0; $i <= 13; $i++) {
            $view = $i;
            $var = 'show_' . $i;
            $pdfs[$var] = PDF::loadview('plan_estudios::app.planes.show_test', compact('view', 'plan', 'ciclos', 'cursos', 'datos_coherencias', 'datos_valoraciones', 'curricula'))
                ->setPaper('A4');
            if ($i == 13) {
                $pdfs[$var]->setOrientation('landscape');
            }
            if (Storage::exists('public/planes/' . $plan->escuela_id . '-' . $plan->curricula . '/' . $var . '.pdf')) {
                Storage::delete('public/planes/' . $plan->escuela_id . '-' . $plan->curricula . '/' . $var . '.pdf');
            }
            $pdfs[$var]->save(storage_path('app/public/planes/' . $plan->escuela_id . '-' . $plan->curricula . '/' . $var . '.pdf'));
            $pdf->addPDF(storage_path('app/public/planes/' . $plan->escuela_id . '-' . $plan->curricula . '/' . $var . '.pdf'), 'all');
        }

        // Merge the files and retrieve its PDF binary content
        $binaryContent = $pdf->merge('string', "mergedpdf.pdf");

        // Return binary content as response
        return response($binaryContent)->header('Content-type', 'application/pdf');
    }

    public function observaciones($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);
        $datos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_escuela_obtener_estadisticas ?', [$plan->id]);
        $datos = $this->convierteConsultaAObjeto($datos)->first();
        $escuelas = Escuela::where('activo', true)->get();
        /*
          * TODO
          * Preparar para grupos de planes curriculares
          * Corregir el hard code >= 30
          */

        $planes = PlanEstudio::select('id', 'escuela_id', 'porcentaje')->where('id', '>=', 30)->get();
        $escuelas->map(function ($escuela) use ($planes) {
            $p = $planes->whereLoose('escuela_id', $escuela->id)->first();
            $escuela->porcentaje = $p ? $p->porcentaje : 0;
            $escuela->plan_id = $p ? $p->id : 0;
            return $escuela;
        });
        $escuelas = $escuelas->sortByDesc('porcentaje');
        return view('plan_estudios::app.planes.observaciones', compact('plan', 'datos', 'escuelas'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit2($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'edit', $plan);
        $datos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_escuela_obtener_estadisticas_edit ?', [$plan->id]);
        $datos = $this->convierteConsultaAObjeto($datos)->first();
        $escuelas = Escuela::where('activo', true)->get();
        /*
          * TODO
          * Preparar para grupos de planes curriculares
          * Corregir el hard code >= 30
          */

        $planes = PlanEstudio::select('id', 'escuela_id', 'porcentaje')->where('id', '>=', 30)->get();
        $escuelas->map(function ($escuela) use ($planes) {
            $p = $planes->whereLoose('escuela_id', $escuela->id)->first();
            $escuela->porcentaje = $p ? $p->porcentaje : 0;
            $escuela->plan_id = $p ? $p->id : 0;
            return $escuela;
        });
        $escuelas = $escuelas->sortByDesc('porcentaje');
        return view('plan_estudios::app.planes.edit', compact('plan', 'datos', 'escuelas'));
    }

    public function edit($plan, Request $request)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $old = $request->has('old');
        if ($old) {
            $this->authorizeForUser(user(), 'edit_old', $plan);
            $datos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_escuela_obtener_estadisticas_edit ?', [$plan->id]);
            $datos = $this->convierteConsultaAObjeto($datos)->first();

            $escuelas = Escuela::where('activo', true)->get();
            $planes = PlanEstudio::select('id', 'escuela_id', 'porcentaje')->where('id', '<', 30)->get();
            $escuelas->map(function ($escuela) use ($planes) {
                $p = $planes->whereLoose('escuela_id', $escuela->id)->first();
                $escuela->porcentaje = $p ? $p->porcentaje : 0;
                $escuela->plan_id = $p ? $p->id : 0;
                return $escuela;
            });

            $escuelas = $escuelas->sortByDesc('porcentaje');
            return view('plan_estudios::app.planes.edit', compact('plan', 'datos', 'escuelas'));
        } else {
            $this->authorizeForUser(user(), 'edit', $plan);
            $datos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_escuela_obtener_estadisticas2 ?', [$plan->id]);
            $datos = $this->convierteConsultaAObjeto($datos)->first();
            $escuelas = Escuela::where('activo', true)->get();
            /*
               * TODO
               * Preparar para grupos de planes curriculares
               * Corregir el hard code >= 30
               */

            $planes = PlanEstudio::select('id', 'escuela_id', 'porcentaje')->where('id', '>=', 30)->get();
            $escuelas->map(function ($escuela) use ($planes) {
                $p = $planes->whereLoose('escuela_id', $escuela->id)->first();
                $escuela->porcentaje = $p ? $p->porcentaje : 0;
                $escuela->plan_id = $p ? $p->id : 0;
                return $escuela;
            });

            $escuelas = $escuelas->sortByDesc('porcentaje');
            if ($plan->grupo_id === 4) {
                return view('plan_estudios::app.planes.editv4', compact('plan', 'datos', 'escuelas'));
            } 
            if ($plan->grupo_id === 3) {
                return view('plan_estudios::app.planes.editv3', compact('plan', 'datos', 'escuelas'));
            }
            return view('plan_estudios::app.planes.edit2', compact('plan', 'datos', 'escuelas'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function reunion($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.reunion', compact('plan'));
    }

    public function datosGenerales($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.0_datos_generales', compact('plan'));
    }

    public function descripcionCarrera($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.1_descripcion_carrera', compact('plan'));
    }

    public function estudioDemanda($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.2_estudio_demanda', compact('plan'));
    }

    public function modeloEducativo($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.3_modelo_educativo', compact('plan'));
    }

    public function perfilEgreso($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.4_perfil_egreso', compact('plan'));
    }

    public function cursos($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);
        $ciclos = Ciclo::orderBy('Numero')->get();
        $departamentos = DepartamentoAcademico::orderBy('nombre')->get();
        return view('plan_estudios::app.planes.edit.4_5_cursos', compact('plan', 'ciclos', 'departamentos'));
    }

    public function equivalencias($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);
        $curriculas = $plan->escuela->curriculas()->orderBy('Curricula', 'Desc')->where('Curricula', '!=', $plan->curricula)->get();
        $curriculas = $this->convierteModelosAObjeto($curriculas);
        $curricula_equivalente = $plan->escuela->curriculas()->where('Curricula', '!=', $plan->curricula)->max('Curricula');
        return view('plan_estudios::app.planes.edit.4_5_equivalencias', compact('plan', 'curriculas', 'curricula_equivalente'));
    }

    public function equivalenciasDobles($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);
        $curriculas = $plan->escuela->curriculas()->orderBy('Curricula', 'Desc')->where('Curricula', '!=', $plan->curricula)->get();
        $curriculas = $this->convierteModelosAObjeto($curriculas);
        $curricula_equivalente = $plan->escuela->curriculas()->where('Curricula', '!=', $plan->curricula)->max('Curricula');

        return view('plan_estudios::app.planes.edit.4_5_equivalencias_dobles', compact('plan', 'curriculas', 'curricula_equivalente'));
    }

    public function areaGeneral($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.5_area_general', compact('plan'));
    }

    public function planEstudios($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.7_plan_estudios', compact('plan'));
    }

    public function perfilDocente($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.8_perfil_docente', compact('plan'));
    }

    public function implementacionCurriculo($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.10_implementacion_curriculo', compact('plan'));
    }

    public function graduacion($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.11_graduacion', compact('plan'));
    }

    public function recursos($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.12_recursos', compact('plan'));
    }

    public function coherencia($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.13_coherencia', compact('plan'));
    }

    public function valoracion($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.13_3_valoracion', compact('plan'));
    }

    public function diagnostico($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.2_diagnostico', compact('plan'));
    }

    public function areasFormacion($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.edit.5_area_general', compact('plan'));
    }

    public function organizacion($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.4_organizacion', compact('plan'));
    }

    public function sumillas($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.5_sumillas', compact('plan'));
    }

    public function perfilDocente2($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.6_perfil_docente', compact('plan'));
    }

    public function graduacio2n($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(), 'show', $plan);

        return view('plan_estudios::app.planes.7_graduacion', compact('plan'));
    }
}
