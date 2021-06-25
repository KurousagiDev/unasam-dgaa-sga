<?php

namespace App\Http\Controllers\Web\PlanEstudios;

use App\Escuela;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use DB;
use App\Http\Controllers\Controller;

class EscuelasController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('addons.plan_estudios.escuelas.index');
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
     * @param Escuela $escuela
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Escuela $escuela)
    {
        $plan_estudio_id = $escuela->plan_estudio->id;

//        $datos = (object)[
//            'nombre' => '',
//            'datos_generales' => [
//                'datos_generales' => $this->calcularCumplimiento($escuela)
//            ]
//        ];
//
        $datos = DB::connection('sqlsrv')->select('EXEC plan_curricular.kw_plan_estudios_escuela_obtener_estadisticas ?', [$plan_estudio_id]);
        $datos = $this->convierteConsultaAObjeto($datos)->first();

        return view('addons.plan_estudios.escuelas.show', compact('escuela', 'datos'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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

    /**
     * @param Escuela $escuela
     */
    private function calcularCumplimiento(Escuela $escuela)
    {
        $cumplidos = 0;
        $detalle = collect([]);
        !!$escuela->plan_estudio->denominacion ? $cumplidos++ : $detalle->push('Denominación');
        count($escuela->plan_estudio->resoluciones) > 0 ? $cumplidos++ : $detalle->push('Resoluciones de aprobación');
        !!$escuela->plan_estudio->resolucion_aprobacion ? $cumplidos++ : $detalle->push('Resolución de consejo de facultad');
        count($escuela->plan_estudio->controldocumentos) > 0 ? $cumplidos++ : $detalle->push('Control de documentos');
        count($escuela->plan_estudio->controlcambios) > 0 ? $cumplidos++ : $detalle->push('Control de cambios');
        count($escuela->plan_estudio->comisionactualizacion) > 0 ? $cumplidos++ : $detalle->push('Comisión de Plan de Estudios Actualizado');

        $datos = compact('cumplidos', 'detalle');
        return $datos;
    }
}
