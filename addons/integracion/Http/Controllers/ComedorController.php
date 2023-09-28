<?php

namespace Integracion\Http\Controllers;

use App\Curricula;
use App\Escuela;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;

class ComedorController extends Controller
{
    public function index(Request $request)
    {
        return view('integracion::pages.comedor.index');
    }

    public function comensales(Request $request)
    {
        $datos = collect(DB::connection('comedor')->select('CALL usako_listar_comensales'));
        return view('integracion::pages.comedor.comensales', compact('datos'));
    }
    public function comensal($comensal, Request $request)
    {
        $inscripcion = collect(DB::connection('comedor')->selectOne('CALL usako_datos_comensal (?)', [$comensal]));
        return view('integracion::pages.comedor.comensal', compact('inscripcion'));
    }

         /**
     * Escuelas
     */
    public function indexEscuelas(Request $request)
    {
        return view('integracion::pages.comedor.escuela.index');
    }
  public function comensalesEscuela(Request $request)
    {
        $escuela_id =  $request->get('escuela_id', user()->escuelas()->first()->id);
        $datos = collect(DB::connection('comedor')->select('CALL usako_listar_comensales_escuela (?)', [(int)$escuela_id]));
        return view('integracion::pages.comedor.escuela.comensales', compact('datos', 'escuela_id'));
    }
}
