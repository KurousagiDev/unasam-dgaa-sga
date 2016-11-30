<?php

namespace App\Http\Controllers;

use App\Escuela;
use App\Semestre;
use Illuminate\Http\Request;

use App\Http\Requests;

class ReporteController extends Controller
{
    public function index()
    {
        $semestres = Semestre::where('Semestre', '>=', '2005-1')->orderBy('Semestre', 'Desc')->get();
        return view('report.index', compact('semestres'))->withEscuelas(Escuela::where('activo','1')->get());
    }
}
