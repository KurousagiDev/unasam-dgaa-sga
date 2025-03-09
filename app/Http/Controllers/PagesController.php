<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Semestre;
class PagesController extends Controller
{
    public function reportes()
    {
        $semestres = Semestre::orderBy('Semestre', 'desc')->get();
        return view('landing.reportes', compact('semestres'));
    }
}
