<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Trabajador;
use App\Semestre;
use DB;

class HorarioDocenteController extends Controller
{
   
   public function horario($dni, $semestre)
    {

        $trabajador = Trabajador::where('Dni', $dni)->firstOrFail();
        $semestre = Semestre::where('Semestre', $semestre)->firstOrFail();
      
        $cabecera = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetCabecera ?,?", array($trabajador->Trabajador, $semestre->Semestre));
        $horarios = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetNuevo ?,?", array($trabajador->Trabajador, $semestre->Semestre));

        //    return View('pages.trabajador.horario.show', compact('trabajador', 'cabecera', 'horarios', 'semestre'));
        return response()->json(['message' => 'Horario docente', 'cabecera' => $cabecera, 'horarios' => $horarios]);

    }
}