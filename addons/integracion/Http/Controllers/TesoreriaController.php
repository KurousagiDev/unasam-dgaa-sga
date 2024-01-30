<?php

namespace Integracion\Http\Controllers;

use App\Curricula;
use App\Escuela;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;

class TesoreriaController extends Controller
{
    public function index(Request $request)
    {
        return view('integracion::pages.tesoreria.index');
    }
    public function monitoreo(Request $request)
    {
        return view('integracion::pages.tesoreria.monitoreo');
    }
    public function indexEscuela(Request $request)
    {
        $escuela_id =  $request->get('escuela_id', user()->escuelas()->first()->id);
        return view('integracion::pages.tesoreria.escuela.index', compact('escuela_id'));
    }
}
