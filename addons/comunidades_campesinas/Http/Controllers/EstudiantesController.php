<?php

namespace ComunidadesCampesinas\Http\Controllers;

use App\Alumno;
use App\Http\Controllers\Controller;
use App\Semestre;
use App\Ciclo;
use App\Rendimiento;
use ComunidadesCampesinas\Models\EstudianteComunidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstudiantesController extends Controller
{

   public function index(Request $request)
   {
      $query = DB::connection('sqlsrv')->table('sga.estudiante_comunidad as ec')
         ->join('Alumno as a', 'a.id', '=', 'ec.alumno_id')
         ->join('Escuela as e', 'e.Escuela', '=', 'a.Escuela')
         ->leftJoin('sga.comunidades_campesinas as cc', 'cc.id', '=', 'ec.comunidad_id')
         ->select(
            'a.id',
            'a.Alumno as codigo',
            'a.NombreCompleto as nombre',
            'e.Descripcion as escuela',
            'cc.nombre as comunidad',
            'ec.cohorte'
         );

      if ($request->has('q')) {
         $q = $request->input('q');
         $query->where(function ($sub) use ($q) {
            $sub->where('a.Alumno', 'like', "%$q%")
               ->orWhere('a.NombreCompleto', 'like', "%$q%");
         });
      }

      if ($request->has('escuela')) {
         $query->where('a.Escuela', $request->input('escuela'));
      }

      $alumnos = $query->orderBy('a.NombreCompleto')->get();

      // Opcional: lista de escuelas para el filtro
      $escuelas = DB::connection('sqlsrv')->table('Escuela')
         ->orderBy('Descripcion')
         ->get(['Escuela', 'Descripcion']);

      $alumnos = collect($alumnos);
      $escuelas = collect($escuelas); 

      return view('comunidades-campesinas::app.alumnos.index', compact('alumnos', 'escuelas'));
   }


   public function ficha($id)
   {
      // Datos del alumno y su cohorte
      $alumno = DB::connection('sqlsrv')->table('Alumno as a')
         ->join('sga.estudiante_comunidad as ec', 'ec.alumno_id', '=', 'a.id')
         ->join('Escuela as e', 'e.Escuela', '=', 'a.Escuela')
         ->leftJoin('sga.comunidades_campesinas as cc', 'cc.id', '=', 'ec.comunidad_id')
         ->where('a.id', $id)
         ->select(
            'a.id',
            'a.Alumno as codigo',
            'a.NombreCompleto as nombre',
            'ec.cohorte',
            'e.Descripcion as escuela',
            'cc.nombre as comunidad'
         )
         ->first();

      // Historial académico por semestre
      $historial = DB::connection('sqlsrv')->table('Rendimiento as r')
         ->join('Curso as cu', function ($join) {
            $join->on('cu.Escuela', '=', 'r.Escuela')
               ->on('cu.Curricula', '=', 'r.Curricula')
               ->on('cu.Curso', '=', 'r.Curso');
         })
         ->where('r.Alumno', $alumno->codigo)
         ->select(
            'r.Semestre',
            DB::raw('AVG(r.Promedio) as promedio'),
            DB::raw('SUM(cu.NumeroCreditos) as creditos')
         )
         ->groupBy('r.Semestre')
         ->orderBy('r.Semestre')
         ->get();

      // Alertas activas
      $alertas = [];

      // R01: PPA Crítico (general promedio)
      $ppa = DB::connection('sqlsrv')->table('Rendimiento as r')
         ->join('Curso as cu', function ($join) {
            $join->on('cu.Escuela', '=', 'r.Escuela')
               ->on('cu.Curricula', '=', 'r.Curricula')
               ->on('cu.Curso', '=', 'r.Curso');
         })
         ->where('r.Alumno', $alumno->codigo)
         ->whereIn('r.TipoAprobado', ['M', 'I', 'X'])
         ->select(DB::raw('SUM(r.Promedio * cu.NumeroCreditos) * 1.0 / NULLIF(SUM(cu.NumeroCreditos), 0) as ppa'))
         ->value('ppa');

      if ($ppa < 11) $alertas[] = 'PPA crítico (R01)';

      // R02: sin matrícula en semestre actual
      $matriculado = DB::connection('sqlsrv')->table('Rendimiento')
         ->where('Alumno', $alumno->codigo)
         ->where('Semestre', config('settings.semestre'))
         ->exists();

      if (!$matriculado) $alertas[] = 'Sin matrícula actual (R02)';

      // R03: avance bajo
      $todosSemestres = Semestre::orderBy('orden')->pluck('Semestre')->toArray();
      $indexActual = array_search(config('settings.semestre'), $todosSemestres);
      $indexInicio = array_search($alumno->cohorte, $todosSemestres);
      $esperados = max(1, ($indexActual - $indexInicio + 1) * 20);

      $creditosAprobados = DB::connection('sqlsrv')->table('Rendimiento as r')
         ->join('Curso as cu', function ($join) {
            $join->on('cu.Escuela', '=', 'r.Escuela')
               ->on('cu.Curricula', '=', 'r.Curricula')
               ->on('cu.Curso', '=', 'r.Curso');
         })
         ->where('r.Alumno', $alumno->codigo)
         ->where('r.Promedio', '>=', 11)
         ->sum('cu.NumeroCreditos');

      if ($creditosAprobados / $esperados < 0.8) $alertas[] = 'Avance bajo (R03)';

      // R04: reprobación mayor al 50%
      $reprobacionAlta = DB::connection('sqlsrv')->table('Rendimiento')
         ->where('Alumno', $alumno->codigo)
         ->groupBy('Semestre')
         ->select(
            'Semestre',
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN Promedio < 11 THEN 1 ELSE 0 END) as reprobados')
         )
         ->havingRaw('SUM(CASE WHEN Promedio < 11 THEN 1 ELSE 0 END) * 1.0 / COUNT(*) >= 0.5')
         ->exists();

      if ($reprobacionAlta) $alertas[] = 'Reprobación >50% en un ciclo (R04)';

      $alertas = collect($alertas);
      $historial = collect($historial);

      return view('comunidades-campesinas::app.alumnos.ficha', compact('alumno', 'historial', 'alertas'));
   }
}
