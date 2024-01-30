<?php

namespace Integracion\Http\Controllers;

use App\Curricula;
use App\Escuela;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;

class FichasController extends Controller
{
    public function index(Request $request)
    {
        return view('integracion::pages.fichas.index');
    }

    public function estudiantes(Request $request)
    {
        $datos = collect(DB::connection('comedor')->select('CALL usako_listar_estudiantes'));
        return view('integracion::pages.fichas.estudiantes', compact('datos'));
    }
}
