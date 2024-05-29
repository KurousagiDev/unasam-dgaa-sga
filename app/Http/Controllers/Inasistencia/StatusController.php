<?php

/**
 * Esta clase se encarga de diagnosticar y corregir la asistencia de los docentes
 * 
 * PHP Version 5.6
 */

namespace App\Http\Controllers\Inasistencia;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Trabajador;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use DB;
use App\Http\Controllers\Controller;
use PDF;


class StatusController extends Controller
{
    public function index(Trabajador $trabajador)
    {
        return view('asistencia.docente.status.index', compact('trabajador'));
    }
}
