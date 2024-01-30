<?php

namespace Integracion\Http\Controllers;

use App\Curricula;
use App\Escuela;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;

class EgresadosController extends Controller
{
    public function index(Request $request)
    {
        return view('integracion::pages.egresados.index');
    }
    public function monitoreo(Request $request)
    {
        return view('integracion::pages.egresados.monitoreo');
    }


    public function estudiantes(Request $request)
    {
        $datos = collect(DB::connection('egresados')->select('CALL usako_listar_estudiantes'));
        //  $datos = $this->convierteConsultaAObjetoSinUTF($datos);
        return view('integracion::pages.egresados.estudiantes', compact('datos'));
    }
    public function estudiante($estudiante, Request $request)
    {
        $inscripcion = collect(DB::connection('egresados')->selectOne('CALL usako_datos_estudiante (?)', [$estudiante]));
        return view('integracion::pages.egresados.estudiante', compact('inscripcion'));
    }
    public function bachilleres(Request $request)
    {
        $datos = collect(DB::connection('egresados')->select('CALL usako_listar_bachilleres'));
        //  $datos = $this->convierteConsultaAObjetoSinUTF($datos);
        return view('integracion::pages.egresados.bachilleres', compact('datos'));
    }

    /**
     * Escuelas
     */
    public function indexEscuelas(Request $request)
    {
        return view('integracion::pages.egresados.escuela.index');
    }
    public function estudiantesEscuela(Request $request)
    {
        $escuela_id =  $request->get('escuela_id', user()->escuelas()->first()->id);
        $datos = collect(DB::connection('egresados')->select('CALL usako_listar_estudiantes_escuela (?)', [sprintf('%02d', $escuela_id)]));
        //  $datos = $this->convierteConsultaAObjetoSinUTF($datos);
        return view('integracion::pages.egresados.escuela.estudiantes', compact('datos', 'escuela_id'));
    }
    public function bachilleresEscuela(Request $request)
    {
        $escuela_id =  $request->get('escuela_id', user()->escuelas()->first()->id);
        $datos = collect(DB::connection('egresados')->select('CALL usako_listar_bachilleres_escuela (?)', [sprintf('%02d', $escuela_id)]));
        //  $datos = $this->convierteConsultaAObjetoSinUTF($datos);
        return view('integracion::pages.egresados.escuela.bachilleres', compact('datos', 'escuela_id'));
    }
}
