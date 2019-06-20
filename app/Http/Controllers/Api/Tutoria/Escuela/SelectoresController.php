<?php

namespace App\Http\Controllers\Api\Tutoria\Escuela;

use App\Semestre;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class SelectoresController extends Controller
{
    public function selectores(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();
        $semestre = Semestre::select('Semestre as nombre', 'Semestre as id')->where('Semestre', $semestre)->firstOrFail();
        $escuela = user()->escuelas()->first();
        return compact('escuelas', 'semestres', 'escuela', 'semestre');
    }
}
