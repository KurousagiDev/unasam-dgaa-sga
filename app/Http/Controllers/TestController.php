<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\Models\Maestros\Lugar;
use PDF;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;


class TestController extends Controller
{
    public function test()
    {
        // $alumnos = Alumno::select('alumno', 'NombreCompleto', 'Escuela', 'Curricula', 'Varon')->with('escuela')->take(1000)->get();
        return view('tests.test');
    }

    public function api()
    {
        $alumnos = Lugar::all();
        return response($alumnos, 200);
    }


    public function test2()
    {
        return PDF::loadView('tests.test2')->stream();
    }
}
