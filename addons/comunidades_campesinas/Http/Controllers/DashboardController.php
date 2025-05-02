<?php

namespace ComunidadesCampesinas\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Semestre;
use App\Ciclo;

use ComunidadesCampesinas\Models\EstudianteComunidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
   public function index()
   {
      $semestreActual = config('settings.semestre');

      // Total de alumnos ingresantes por comunidad
      $totalAlumnos = DB::connection('sqlsrv')
         ->table('sga.estudiante_comunidad')
         ->count();

      // Alumnos con alertas activas
      $alumnosConAlertas = DB::connection('sqlsrv')->table('sga.estudiante_comunidad as ec')
         ->join('Alumno as a', 'a.id', '=', 'ec.alumno_id')
         ->join('Rendimiento as r', 'r.Alumno', '=', 'a.Alumno')
         ->join('Curso as cu', function ($join) {
            $join->on('cu.Escuela', '=', 'r.Escuela')
               ->on('cu.Curricula', '=', 'r.Curricula')
               ->on('cu.Curso', '=', 'r.Curso');
         })
         ->select('a.Alumno as codigo', DB::raw('
            SUM(r.Promedio * cu.NumeroCreditos) * 1.0 / NULLIF(SUM(cu.NumeroCreditos), 0) as ppa
        '))
         ->groupBy('a.Alumno')
         ->havingRaw('SUM(r.Promedio * cu.NumeroCreditos) * 1.0 / NULLIF(SUM(cu.NumeroCreditos), 0) < 11')
         ->count();

      // Escuela con más alumnos en riesgo
      $escuelaRiesgo = DB::connection('sqlsrv')->table('sga.estudiante_comunidad as ec')
         ->join('Alumno as a', 'a.id', '=', 'ec.alumno_id')
         ->join('Rendimiento as r', 'r.Alumno', '=', 'a.Alumno')
         ->join('Escuela as e', 'e.Escuela', '=', 'a.Escuela')
         ->join('Curso as cu', function ($join) {
            $join->on('cu.Escuela', '=', 'r.Escuela')
               ->on('cu.Curricula', '=', 'r.Curricula')
               ->on('cu.Curso', '=', 'r.Curso');
         })
         ->select('e.Descripcion as escuela', DB::raw('
            COUNT(DISTINCT a.Alumno) as total
        '))
         ->groupBy('e.Descripcion')
         ->orderBy('total', 'desc')
         ->limit(1)
         ->value('escuela');

      // Comunidad con mayor representación
      $comunidadTop = DB::connection('sqlsrv')->table('sga.estudiante_comunidad as ec')
         ->join('sga.comunidades_campesinas as cc', 'cc.id', '=', 'ec.comunidad_id')
         ->select('cc.nombre', DB::raw('count(*) as total'))
         ->groupBy('cc.nombre')
         ->orderBy('total', 'desc')
         ->limit(1)
         ->value('nombre');

      // Alumnos por escuela (para gráfico)
      $porEscuela = DB::connection('sqlsrv')->table('Alumno as a')
         ->join('sga.estudiante_comunidad as ec', 'ec.alumno_id', '=', 'a.id')
         ->join('Escuela as e', 'e.Escuela', '=', 'a.Escuela')
         ->select('e.Descripcion as escuela', DB::raw('count(*) as total'))
         ->groupBy('e.Descripcion')
         ->orderBy('e.Descripcion')
         ->get();

      // Alertas por escuela (para gráfico apilado básico)
      $alertasPorEscuela = DB::connection('sqlsrv')->table('Escuela')
         ->select('Descripcion as escuela')
         ->orderBy('Descripcion')
         ->get(); // se pueden enriquecer luego

      return view('comunidades-campesinas::app.dashboard', compact(
         'semestreActual',
         'totalAlumnos',
         'alumnosConAlertas',
         'escuelaRiesgo',
         'comunidadTop',
         'porEscuela',
         'alertasPorEscuela'
      ));
   }
}
