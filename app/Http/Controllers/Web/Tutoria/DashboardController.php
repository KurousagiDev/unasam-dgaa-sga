<?php

namespace App\Http\Controllers\Web\Tutoria;

use App\Models\Tutoria\Tutor;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function administrador(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $tutores = Tutor::where('semestre', $semestre)->count();

        return view('tutoria.dashboard.administrador', compact('semestre', 'tutores'));
    }
}
