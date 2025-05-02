<?php

namespace ComunidadesCampesinas\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Semestre;
use App\Ciclo;

use ComunidadesCampesinas\Models\EstudianteComunidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlertasController extends Controller
{
   public function ppaCritico(Request $request)
   {
      $escuelas = user()->escuelas->sortBy('nombre');
      $semestres = EstudianteComunidad::select('cohorte as Semestre')->distinct()->orderBy('cohorte', 'desc')->get();
      $semestre = $request->semestre ?? config('settings.semestre') ?? $semestres->first()->Semestre;

      // Obtener alumnos con su PPA ponderado
      $alumnos = DB::connection('sqlsrv')->table('sga.estudiante_comunidad as ec')
         ->join('Alumno as a', 'a.id', '=', 'ec.alumno_id')
         ->join('Rendimiento as r', 'r.Alumno', '=', 'a.Alumno')
         ->join('Curso as cu', function ($join) {
            $join->on('cu.Escuela', '=', 'r.Escuela')
               ->on('cu.Curricula', '=', 'r.Curricula')
               ->on('cu.Curso', '=', 'r.Curso');
         })
         ->join('Escuela as e', 'e.Escuela', '=', 'r.Escuela')
         ->where('ec.cohorte', $semestre)
         ->where('r.Semestre', $semestre)
         ->whereIn('r.TipoAprobado', ['M', 'I', 'X'])
         ->groupBy('a.Alumno', 'a.NombreCompleto', 'ec.cohorte', 'e.Descripcion')
         ->select(
            'a.Alumno as codigo',
            'a.NombreCompleto as nombre',
            'ec.cohorte',
            'e.Descripcion as escuela',
            DB::raw('SUM(r.Promedio * cu.NumeroCreditos) * 1.0 / NULLIF(SUM(cu.NumeroCreditos), 0) as ppa')
         )
         ->havingRaw('SUM(r.Promedio * cu.NumeroCreditos) * 1.0 / NULLIF(SUM(cu.NumeroCreditos), 0) < 11')
         ->get();


      $alumnos = collect($alumnos);
      // Agrupar para gráfico: Escuela + Cohorte
      $agrupado = $alumnos->groupBy(function ($item) {
         return $item->escuela . '|' . $item->cohorte;
      })->map(function ($grupo) {
         $item = $grupo->first();
         return (object)[
            'escuela' => $item->escuela,
            'cohorte' => $item->cohorte,
            'cantidad' => $grupo->count()
         ];
      })->values();

      // Mini dashboard
      $total = $alumnos->count();
      $escuela_top = $agrupado->groupBy('escuela')->map(function ($items) {
         return $items->sum('cantidad');
      })->sort()->keys()->first();
      $cohorte_top = $agrupado->groupBy('cohorte')->map(function ($items) {
         return $items->sum('cantidad');
      })->sort()->keys()->first();

      return view('comunidades-campesinas::app.alertas.ppa-critico', compact(
         'semestres',
         'semestre',
         'agrupado',
         'alumnos',
         'total',
         'escuela_top',
         'cohorte_top'
      ));
   }

   public function sinMatricula(Request $request)
   {
      $escuelas = user()->escuelas->sortBy('nombre');
      $semestres = EstudianteComunidad::select('cohorte as Semestre')->distinct()->orderBy('cohorte', 'desc')->get();
      $semestreActual = $request->semestre ?? config('settings.semestre') ?? $semestres->first()->Semestre;

      // Ciclos en el sistema, ordenados
      $todosSemestres = Semestre::query()
         ->where('Semestre', 'NOT LIKE', '%-0')
         ->where('Semestre', 'NOT LIKE', '%R')
         ->orderBy('orden')
         ->pluck('Semestre')
         ->toArray();

      // Ciclos desde cohorte hasta el actual
      $indexActual = array_search($semestreActual, $todosSemestres);


      if ($indexActual === false) {
         abort(500, 'El semestre actual no está en la tabla de Ciclo.');
      }

      // Recuperar alumnos y sus ciclos de matrícula
      $alumnos = collect(DB::connection('sqlsrv')->table('sga.estudiante_comunidad as ec')
         ->join('Alumno as a', 'a.id', '=', 'ec.alumno_id')
         ->join('Rendimiento as r', 'r.Alumno', '=', 'a.Alumno')
         ->join('Escuela as e', 'e.Escuela', '=', 'r.Escuela')
         ->select(
            'a.Alumno as codigo',
            'a.NombreCompleto as nombre',
            'ec.cohorte',
            'e.Descripcion as escuela',
            'r.Semestre'
         )
         ->where('ec.cohorte', '<=', $semestreActual)
         ->get())
         ->groupBy('codigo');



      $alumnosConFaltantes = [];

      foreach ($alumnos as $codigo => $registros) {
         $cohorte = $registros->first()->cohorte;
         $indexInicio = array_search($cohorte, $todosSemestres);

         if ($indexInicio === false || $indexInicio > $indexActual) {
            continue;
         }

         $esperados = array_slice($todosSemestres, $indexInicio, $indexActual - $indexInicio + 1);
         $matriculados = $registros->pluck('Semestre')->unique()->toArray();
         $faltantes = array_values(array_diff($esperados, $matriculados));

         if (count($faltantes) > 0) {
            $alumnosConFaltantes[] = (object)[
               'codigo' => $codigo,
               'nombre' => $registros->first()->nombre,
               'escuela' => $registros->first()->escuela,
               'cohorte' => $cohorte,
               'faltantes' => $faltantes,
               'total' => count($faltantes),
            ];
         }
      }

      // Agrupación para vista resumen
      $agrupado = collect($alumnosConFaltantes)->groupBy('escuela')->map(function ($grupo) {
         return (object)[
            'escuela' => $grupo->first()->escuela,
            'cantidad' => $grupo->count(),
         ];
      })->values();

      return view('comunidades-campesinas::app.alertas.sin-matricula', compact(
         'semestres',
         'semestreActual',
         'agrupado',
         'alumnosConFaltantes'
      ));
   }

   public function bajoAvance(Request $request)
   {
      $escuelas = user()->escuelas->sortBy('nombre');
      $semestres = EstudianteComunidad::select('cohorte as Semestre')->distinct()->orderBy('cohorte', 'desc')->get();
      $semestreActual = $request->semestre ?? config('settings.semestre') ?? $semestres->first()->Semestre;

      // Lista cronológica de semestres
      $todosSemestres = Semestre::query()
         ->where('Semestre', 'NOT LIKE', '%-0')
         ->where('Semestre', 'NOT LIKE', '%R')
         ->orderBy('orden')
         ->pluck('Semestre')
         ->toArray();

      $indexActual = array_search($semestreActual, $todosSemestres);

      if ($indexActual === false) {
         abort(500, 'El semestre actual no está en la tabla de Semestre.');
      }

      // Obtener rendimientos agrupados por alumno
      $registros = collect(DB::connection('sqlsrv')->table('sga.estudiante_comunidad as ec')
         ->join('Alumno as a', 'a.id', '=', 'ec.alumno_id')
         ->join('Rendimiento as r', 'r.Alumno', '=', 'a.Alumno')
         ->join('Curso as cu', function ($join) {
            $join->on('cu.Escuela', '=', 'r.Escuela')
               ->on('cu.Curricula', '=', 'r.Curricula')
               ->on('cu.Curso', '=', 'r.Curso');
         })
         ->join('Escuela as e', 'e.Escuela', '=', 'r.Escuela')
         ->select(
            'a.Alumno as codigo',
            'a.NombreCompleto as nombre',
            'ec.cohorte',
            'e.Descripcion as escuela',
            'r.Semestre',
            'r.Promedio',
            'cu.NumeroCreditos'
         )
         ->where('ec.cohorte', '<=', $semestreActual)
         ->get())
         ->groupBy('codigo');

      $alumnosEnRiesgo = [];

      foreach ($registros as $codigo => $registrosAlumno) {
         $first = $registrosAlumno->first();
         $cohorte = $first->cohorte;
         $indexInicio = array_search($cohorte, $todosSemestres);

         if ($indexInicio === false || $indexInicio > $indexActual) {
            continue;
         }

         $ciclosEsperados = $indexActual - $indexInicio + 1;
         $creditosEsperados = $ciclosEsperados * 20;

         $creditosAprobados = $registrosAlumno
            ->filter(function ($r) {
               return $r->Promedio >= 11;
            })
            ->sum('NumeroCreditos');

         $avance = $creditosEsperados > 0
            ? $creditosAprobados / $creditosEsperados
            : 1;

         if ($avance < 0.80) {
            $alumnosEnRiesgo[] = (object)[
               'codigo' => $codigo,
               'nombre' => $first->nombre,
               'escuela' => $first->escuela,
               'cohorte' => $cohorte,
               'creditos_aprobados' => round($creditosAprobados, 2),
               'creditos_esperados' => $creditosEsperados,
               'avance' => round($avance * 100, 1) . '%',
            ];
         }
      }

      // Agrupación para resumen
      $agrupado = collect($alumnosEnRiesgo)->groupBy('escuela')->map(function ($grupo) {
         return (object)[
            'escuela' => $grupo->first()->escuela,
            'cantidad' => $grupo->count()
         ];
      })->values();

      return view('comunidades-campesinas::app.alertas.bajo-avance', compact(
         'semestres',
         'semestreActual',
         'agrupado',
         'alumnosEnRiesgo'
      ));
   }

   public function perdidaCursos(Request $request)
   {
      $escuelas = user()->escuelas->sortBy('nombre');
      $semestres = EstudianteComunidad::select('cohorte as Semestre')->distinct()->orderBy('cohorte', 'desc')->get();
      $semestreActual = $request->semestre ?? config('settings.semestre') ?? $semestres->first()->Semestre;

      // Obtener datos agrupados por alumno + semestre
      $registros = collect(
         DB::connection('sqlsrv')->table('sga.estudiante_comunidad as ec')
            ->join('Alumno as a', 'a.id', '=', 'ec.alumno_id')
            ->join('Rendimiento as r', 'r.Alumno', '=', 'a.Alumno')
            ->join('Escuela as e', 'e.Escuela', '=', 'r.Escuela')
            ->select(
               'a.Alumno as codigo',
               'a.NombreCompleto as nombre',
               'ec.cohorte',
               'e.Descripcion as escuela',
               'r.Semestre',
               DB::raw('COUNT(*) as total_cursos'),
               DB::raw('SUM(CASE WHEN r.Promedio < 11 THEN 1 ELSE 0 END) as reprobados')
            )
            ->groupBy('a.Alumno', 'a.NombreCompleto', 'ec.cohorte', 'e.Descripcion', 'r.Semestre')
            ->get()
      );

      // Alumnos en riesgo si al menos un ciclo tiene >50% de cursos desaprobados
      $riesgo = [];

      foreach ($registros->groupBy('codigo') as $codigo => $grupos) {
         foreach ($grupos as $g) {
            if ($g->total_cursos > 0 && ($g->reprobados / $g->total_cursos) >= 0.5) {
               $riesgo[] = (object)[
                  'codigo' => $codigo,
                  'nombre' => $g->nombre,
                  'escuela' => $g->escuela,
                  'cohorte' => $g->cohorte,
                  'semestre' => $g->Semestre,
                  'total_cursos' => $g->total_cursos,
                  'reprobados' => $g->reprobados,
                  'porcentaje' => round(($g->reprobados / $g->total_cursos) * 100, 1) . '%',
               ];
               break; // basta con un semestre en riesgo
            }
         }
      }

      // Agrupación para resumen
      $agrupado = collect($riesgo)->groupBy('escuela')->map(function ($grupo) {
         return (object)[
            'escuela' => $grupo->first()->escuela,
            'cantidad' => $grupo->count()
         ];
      })->values();

      return view('comunidades-campesinas::app.alertas.perdida-cursos', compact(
         'semestres',
         'semestreActual',
         'agrupado',
         'riesgo'
      ));
   }
}
