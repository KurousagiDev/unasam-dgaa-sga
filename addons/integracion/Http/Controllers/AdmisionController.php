<?php

namespace Integracion\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;

class AdmisionController extends Controller
{
    public function index(Request $request)
    {
        return view('integracion::pages.admision.index');
    }
    public function monitoreo(Request $request)
    {
        return view('integracion::pages.admision.monitoreo');
    }

    public function postulantes(Request $request)
    {
        $admision_id =  $request->get('admision_id', 1);
        $datos = collect(DB::connection('admision')->select('CALL usako_listar_postulantes (?)', [$admision_id]));
        return view('integracion::pages.admision.postulantes', compact('datos', 'admision_id'));
    }

    public function postulante($postulante, Request $request)
    {
        $inscripcion = collect(DB::connection('admision')->selectOne('CALL usako_datos_inscripcion (?)', [$postulante]));
        return view('integracion::pages.admision.postulante', compact('inscripcion'));
    }
    public function ingresantes(Request $request)
    {
        $admision_id =  $request->get('admision_id', 1);
        $datos = collect(DB::connection('admision')->select('CALL usako_listar_ingresantes (?)', [$admision_id]));
        return view('integracion::pages.admision.ingresantes', compact('datos', 'admision_id'));
    }

    public function ingresante($ingresante, Request $request)
    {
        $inscripcion = collect(DB::connection('admision')->selectOne('CALL usako_datos_inscripcion (?)', [$ingresante]));
        return view('integracion::pages.admision.postulante', compact('inscripcion'));
    }
    public function vacantes(Request $request)
    {
        $admision_id =  $request->get('admision_id', 1);
        $datos = collect(DB::connection('admision')->select('CALL usako_listar_vacantes (?)', [$admision_id]));
        return view('integracion::pages.admision.vacantes', compact('datos', 'admision_id'));
    }


    /**
     * Escuelas
     */


    public function indexEscuelas(Request $request)
    {
        return view('integracion::pages.admision.escuela.index');
    }
    public function postulantesEscuela(Request $request)
    {
        $admision_id =  $request->get('admision_id', 2);
        $escuela_id =  $request->get('escuela_id', user()->escuelas()->first()->id);

        $datos = collect(DB::connection('admision')->select('CALL usako_listar_postulantes_escuela (?, ?)', [$admision_id, (int)$escuela_id]));
        return view('integracion::pages.admision.escuela.postulantes', compact('datos', 'admision_id', 'escuela_id'));
    }

    public function ingresantesEscuela(Request $request)
    {
        $admision_id =  $request->get('admision_id', 1);
        $escuela_id =  $request->get('escuela_id', user()->escuelas()->first()->id);
        $datos = collect(DB::connection('admision')->select('CALL usako_listar_ingresantes_escuela (?, ?)', [$admision_id, (int)$escuela_id]));
        return view('integracion::pages.admision.escuela.ingresantes', compact('datos', 'admision_id', 'escuela_id'));
    }
    public function noIngresantesEscuela(Request $request)
    {
        $admision_id =  $request->get('admision_id', 1);
        $escuela_id =  $request->get('escuela_id', user()->escuelas()->first()->id);
        $datos = collect(DB::connection('admision')->select('CALL usako_listar_no_ingresantes_escuela (?, ?)', [$admision_id, (int)$escuela_id]));
        
        return view('integracion::pages.admision.escuela.no_ingresantes', compact('datos', 'admision_id', 'escuela_id'));
    }
}
