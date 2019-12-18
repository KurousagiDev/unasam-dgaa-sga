<?php

namespace App\Http\Controllers\Web\PlanEstudios;

use App\Escuela;
use App\Models\Sga\PlanEstudio;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use DB;
use App\Http\Controllers\Controller;

class PlanesController extends Controller
{
    use AsignaVariables;

    public function __construct()
    {
      //  $this->middleware('can:manage,escuela');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
    public function show($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(),'show', $plan);
        $datos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_escuela_obtener_estadisticas ?', [$plan->id]);
        $datos = $this->convierteConsultaAObjeto($datos)->first();

        return view('plan_estudios.planes.show', compact('plan', 'datos'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(),'show', $plan);
        $datos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_escuela_obtener_estadisticas_edit ?', [$plan->id]);
        $datos = $this->convierteConsultaAObjeto($datos)->first();

        return view('plan_estudios.planes.edit', compact('plan', 'datos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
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

    public function datosGenerales($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(),'show', $plan);

        return view('plan_estudios.planes.1_datos_generales', compact('plan'));
    }

    public function diagnostico($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(),'show', $plan);

        return view('plan_estudios.planes.2_diagnostico', compact('plan'));
    }

    public function areasFormacion($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(),'show', $plan);

        return view('plan_estudios.planes.3_areas_formacion', compact('plan'));
    }

    public function organizacion($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(),'show', $plan);

        return view('plan_estudios.planes.4_organizacion', compact('plan'));
    }

    public function sumillas($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(),'show', $plan);

        return view('plan_estudios.planes.5_sumillas', compact('plan'));
    }

    public function perfilDocente($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(),'show', $plan);

        return view('plan_estudios.planes.6_perfil_docente', compact('plan'));
    }

    public function graduacion($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(),'show', $plan);

        return view('plan_estudios.planes.7_graduacion', compact('plan'));
    }

    public function recursos($plan)
    {
        $plan = PlanEstudio::findOrFail($plan);
        $this->authorizeForUser(user(),'show', $plan);

        return view('plan_estudios.planes.8_recursos', compact('plan'));
    }
}
