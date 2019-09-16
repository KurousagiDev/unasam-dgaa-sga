<?php

namespace App\Http\Controllers\web\Facultad;

use App\CursoProgramado;
use App\Departamento;
use App\DepartamentoAcademico;
use App\Escuela;
use App\Formula;
use App\Semestre;
use App\Silabo;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DecanoController extends Controller
{

    public function index($facultad)
    {
        $facultad = user()->facultades()->findOrFail($facultad);
        $Escuelas = user()->escuelas;
        return view('app.facultad.plan.index', compact('Escuelas', 'facultad'));
    }

}
