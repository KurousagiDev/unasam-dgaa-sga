<?php

namespace Integracion\Http\Controllers;

use App\Curricula;
use App\Escuela;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;

class CampusController extends Controller
{
    public function index(Request $request)
    {
        return view('integracion::pages.campus.index');
    }    
    public function indexEscuela(Request $request)
    {
        $escuela_id =  $request->get('escuela_id', user()->escuelas()->first()->id);
        return view('integracion::pages.campus.escuela.index', compact('escuela_id'));
    }
    public function indexDepartamento(Request $request)
    {
        $departamento_id =  $request->get('departamento_id', user()->departamentos()->first()->id);
        return view('integracion::pages.campus.departamento.index', compact('departamento_id'));
    }
}
