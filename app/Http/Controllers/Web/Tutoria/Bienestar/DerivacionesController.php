<?php

namespace App\Http\Controllers\Web\Tutoria\Bienestar;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class DerivacionesController extends Controller
{
    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        return view('tutoria.bienestar.derivaciones.index', compact('semestre'));
    }
}
