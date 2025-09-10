<?php

namespace SeguimientoAcademico\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Semestre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportesEscuelasController extends Controller
{
   public function ingresantes(Request $request)
   {
      $escuelas = user()->escuelas->sortBy('nombre');

      $semestres = DB::connection('sqlsrv')->table('Semestre')->orderBy('orden', 'desc')->pluck('Semestre');
      $semestre = $request->semestre ?? config('settings.semestre') ?? $semestres->first();

      $tipo = 'escuela';
      if ($request->escuela == 'resumen' || $request->escuela == null) {
         $tipo = 'resumen';
      }
      if ($tipo == 'resumen') {
         $datos = collect(DB::connection('sqlsrv')->table('Escuela')
            ->join('Alumno', 'Alumno.Escuela', '=', 'Escuela.Escuela')
            ->select('Escuela.Descripcion as escuela', 'Escuela.Abreviatura as abreviacion', 'Alumno.SemestreIngreso as semestre_ingreso', DB::raw('count(*) as cantidad'))
            ->where('Alumno.SemestreIngreso', $semestre)
            ->groupBy('Escuela.Descripcion', 'Escuela.Abreviatura', 'Alumno.SemestreIngreso')
            ->get());
         $escuela = null;
         return view('seguimiento-academico::app.escuelas.ingresantes', compact('datos', 'escuelas', 'tipo', 'semestres', 'semestre', 'escuela'));
      }
      $escuela = $escuelas->where('id', $request->escuela)->first();
      $datos = collect(DB::connection('sqlsrv')->table('Escuela')
         ->join('Alumno', 'Alumno.Escuela', '=', 'Escuela.Escuela')
         ->leftJoin('sga.estudiante_comunidad as ec', 'ec.alumno_id', '=', 'Alumno.id')
         ->where(DB::raw('CAST(Escuela.Escuela as INT)'), $escuela->id)
         ->where(function ($query) use ($semestre) {
            $query->where('ec.cohorte', $semestre)
                  ->orWhere(function ($q) use ($semestre) {
                     $q->whereNull('ec.cohorte')
                       ->where('Alumno.SemestreIngreso', $semestre);
                  });
         })
         ->select(
            'Escuela.Descripcion as escuela',
            'Alumno.SemestreIngreso as semestre_ingreso',
            'Alumno.Alumno as codigo',
            'Alumno.NombreCompleto as nombre',
            'ec.observaciones as observaciones'
         )->get());

      return view('seguimiento-academico::app.escuelas.ingresantes', compact('datos', 'escuelas', 'escuela', 'tipo', 'semestres', 'semestre'));
   }


   public function distribucionGeografica(Request $request)
   {
      $escuelas = user()->escuelas->sortBy('nombre');
      $semestres = DB::connection('sqlsrv')->table('Semestre')->orderBy('orden', 'desc')->pluck('Semestre');
      $semestre = $request->semestre ?? config('settings.semestre') ?? $semestres->first();

      $tipo = 'resumen';

      if ($request->escuela && $request->escuela !== 'resumen') {
         $tipo = 'escuela';
      }

      if ($tipo === 'resumen') {
         // Distribución por escuela
         $datos = DB::connection('sqlsrv')->table('Escuela')
            ->join('Alumno', 'Alumno.Escuela', '=', 'Escuela.Escuela')
            ->select(
               'Escuela.Descripcion as escuela',
               DB::raw('count(*) as cantidad')
            )
            ->where('Alumno.SemestreIngreso', $semestre)
            ->groupBy('Escuela.Descripcion')
            ->orderBy('cantidad', 'desc')
            ->get();
         $datos = collect($datos);
         $escuela = null;
      } else {
         $escuela = $escuelas->where('id', $request->escuela)->first();

         // Distribución por ciclo dentro de la escuela
         $datos = DB::connection('sqlsrv')->table('Ciclo')
            ->join('Escuela', 'Escuela.Escuela', '=', 'Ciclo.Escuela')
            ->leftJoin('Alumno', function ($join) {
               $join->on('Alumno.Escuela', '=', 'Escuela.Escuela')
                    ->on('Alumno.CicloActual', '=', 'Ciclo.Ciclo');
            })
            ->where(DB::raw('CAST(Escuela.Escuela as INT)'), $escuela->id)
            ->select(
               'Ciclo.Numero as ciclo',
               DB::raw('count(Alumno.id) as cantidad')
            )
            ->groupBy('Ciclo.Numero')
            ->orderBy('Ciclo.Numero')
            ->get();
         $datos = collect($datos);
      }

      return view('seguimiento-academico::app.escuelas.distribucion-geografica', compact(
         'datos',
         'escuelas',
         'semestres',
         'semestre',
         'tipo',
         'escuela'
      ));
   }

   public function rendimientoAcademico(Request $request)
   {
      $escuelas = user()->escuelas->sortBy('nombre');
      $semestres = DB::connection('sqlsrv')->table('Semestre')->orderBy('orden', 'desc')->pluck('Semestre');
      $semestre = $request->semestre ?? config('settings.semestre') ?? $semestres->first();

      $datos = DB::connection('sqlsrv')->table('Alumno as a')
         ->join('Rendimiento as r', function ($join) {
            $join->on('r.Alumno', '=', 'a.Alumno');
         })
         ->join('Curso as cu', function ($join) {
            $join->on('cu.Escuela', '=', 'r.Escuela')
               ->on('cu.Curricula', '=', 'r.Curricula')
               ->on('cu.Curso', '=', 'r.Curso');
         })
         ->join('Ciclo as c', 'c.Ciclo', '=', 'cu.Ciclo')
         ->join('Escuela as e', 'e.Escuela', '=', 'r.Escuela')
         ->where('a.SemestreIngreso', $semestre)
         ->where('r.TipoAprobado', 'M')
         ->where('r.Semestre', '!=', config('settings.semestre'))
         ->select(
            'e.Descripcion as escuela',
            'c.Numero as ciclo',
            DB::raw('AVG(r.Promedio) as ppa_promedio'),
            DB::raw('COUNT(DISTINCT r.Alumno) as cantidad_alumnos')
         )
         ->groupBy('e.Descripcion', 'c.Numero')
         ->orderBy('e.Descripcion')
         ->orderBy('c.Numero')
         ->get();

      $datos = collect($datos);

      return view('seguimiento-academico::app.escuelas.rendimiento-promedio', compact(
         'datos',
         'escuelas',
         'semestres',
         'semestre'
      ));
   }

   public function alertasAcademicas(Request $request)
   {
      $escuelas = user()->escuelas->sortBy('nombre');
      $semestres = DB::connection('sqlsrv')->table('Semestre')->orderBy('orden', 'desc')->pluck('Semestre');
      $semestre = $request->semestre ?? config('settings.semestre') ?? $semestres->first();
      $semestreObj = Semestre::where('Semestre', $semestre)->firstOrFail();

      $datos = collect(DB::connection('sqlsrv')->table('Alumno as a')
         ->join('Rendimiento as r', 'r.Alumno', '=', 'a.Alumno')
         ->join('Curso as cu', function ($join) {
            $join->on('cu.Escuela', '=', 'r.Escuela')
               ->on('cu.Curricula', '=', 'r.Curricula')
               ->on('cu.Curso', '=', 'r.Curso');
         })
         ->join('Escuela as e', 'e.Escuela', '=', 'r.Escuela')
         ->where('a.SemestreIngreso', $semestre)
         ->select(
            'e.Descripcion as escuela',
            'e.Abreviatura as abreviacion',
            'r.Alumno',
            DB::raw('AVG(r.Promedio) as ppa'),
            DB::raw('SUM(cu.NumeroCreditos) as creditos'),
            DB::raw('MAX(CASE WHEN r.Semestre = \'' . $semestre . '\' THEN 1 ELSE 0 END) as matriculado')
         )
         ->groupBy('e.Descripcion', 'e.Abreviatura', 'r.Alumno')
         ->get())
         ->groupBy('escuela')
         ->map(function ($grupo) use ($semestre) {
            $escuela = $grupo->first()->escuela;
            $abreviacion = $grupo->first()->abreviacion;
            $alertas = ['ppa' => 0, 'nomatricula' => 0, 'creditos' => 0];

            foreach ($grupo as $alumno) {
               if ($alumno->ppa < 9) $alertas['ppa']++;
               if (!$alumno->matriculado) $alertas['nomatricula']++;
               if ($alumno->creditos < 50) $alertas['creditos']++;
            }

            return (object)[
               'escuela' => $escuela,
               'abreviacion' => $abreviacion,
               'cohorte' => $semestre,
               'ppa_bajo' => $alertas['ppa'],
               'sin_matricula' => $alertas['nomatricula'],
               'creditos_bajos' => $alertas['creditos'],
               'total' => array_sum($alertas)
            ];
         })->values();

      $datos = collect($datos);

      return view('seguimiento-academico::app.escuelas.alertas-academicas', compact(
         'datos',
         'escuelas',
         'semestres',
         'semestre'
      ));
   }
}
