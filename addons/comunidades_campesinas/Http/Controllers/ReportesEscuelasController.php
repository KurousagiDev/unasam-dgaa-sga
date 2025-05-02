<?php

namespace ComunidadesCampesinas\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Semestre;
use ComunidadesCampesinas\Models\EstudianteComunidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportesEscuelasController extends Controller
{
   public function ingresantes(Request $request)
   {
      $escuelas = user()->escuelas->sortBy('nombre');

      $semestres = EstudianteComunidad::select('cohorte as Semestre')->distinct()->orderBy('cohorte', 'desc')->get();
      $semestre = $request->semestre ?? config('settings.semestre') ?? $semestres->first()->Semestre;

      $tipo = 'escuela';

      if ($request->escuela == 'resumen' || $request->escuela == null) {
         $tipo = 'resumen';
      }

      if ($tipo == 'resumen') {
         $datos = collect(DB::connection('sqlsrv')->table('Escuela')
            ->join('Alumno', 'Alumno.Escuela', '=', 'Escuela.Escuela')
            ->join('sga.estudiante_comunidad as ec', 'ec.alumno_id', '=', 'Alumno.id')
            ->select('Escuela.Descripcion as escuela', 'Escuela.Abreviatura as abreviacion', 'ec.cohorte as semestre_ingreso', DB::raw('count(*) as cantidad'))
            ->where('ec.cohorte', $semestre)
            ->groupBy('Escuela.Descripcion', 'Escuela.Abreviatura', 'ec.cohorte')
            ->get());
         $escuela = null;
         return view('comunidades-campesinas::app.escuelas.ingresantes', compact('datos', 'escuelas', 'tipo', 'semestres', 'semestre', 'escuela'));
      }

      $escuela = $escuelas->where('id', $request->escuela)->first();

      $datos = collect(DB::connection('sqlsrv')->table('Escuela')
         ->join('Alumno', 'Alumno.Escuela', '=', 'Escuela.Escuela')
         ->join('sga.estudiante_comunidad as ec', 'ec.alumno_id', '=', 'Alumno.id')
         ->join('sga.comunidades_campesinas as cc', 'cc.id', '=', 'ec.comunidad_id')
         ->where(DB::raw('CAST(Escuela.Escuela as INT)'), $escuela->id)
         ->where('ec.cohorte', $semestre)
         ->select(
            'Escuela.Descripcion as escuela',
            'ec.cohorte as semestre_ingreso',
            'Alumno.Alumno as codigo',
            'Alumno.NombreCompleto as nombre',
            'cc.nombre as comunidad',
            'ec.observaciones as observaciones'

         )->get());

      return view('comunidades-campesinas::app.escuelas.ingresantes', compact('datos', 'escuelas', 'escuela', 'tipo', 'semestres', 'semestre'));
   }


   public function distribucionGeografica(Request $request)
   {
      $escuelas = user()->escuelas->sortBy('nombre');
      $semestres = EstudianteComunidad::select('cohorte as Semestre')->distinct()->orderBy('cohorte', 'desc')->get();
      $semestre = $request->semestre ?? config('settings.semestre') ?? $semestres->first()->Semestre;

      $tipo = 'resumen';

      if ($request->escuela && $request->escuela !== 'resumen') {
         $tipo = 'escuela';
      }

      if ($tipo === 'resumen') {
         $datos = DB::connection('sqlsrv')->table('Alumno')
            ->join('Escuela', 'Alumno.Escuela', '=', 'Escuela.Escuela')
            ->join('sga.estudiante_comunidad as ec', 'ec.alumno_id', '=', 'Alumno.id')
            ->join('sga.comunidades_campesinas as cc', 'cc.id', '=', 'ec.comunidad_id')
            ->select(
               'cc.nombre as comunidad',
               DB::raw('count(*) as cantidad')
            )
            ->where('ec.cohorte', $semestre)
            ->groupBy('cc.nombre')
            ->orderBy('cantidad', 'desc')
            ->get();
         $datos = collect($datos);
         $escuela = null;
      } else {
         $escuela = $escuelas->where('id', $request->escuela)->first();

         $datos = DB::connection('sqlsrv')->table('Alumno')
            ->join('Escuela', 'Alumno.Escuela', '=', 'Escuela.Escuela')
            ->join('sga.estudiante_comunidad as ec', 'ec.alumno_id', '=', 'Alumno.id')
            ->join('sga.comunidades_campesinas as cc', 'cc.id', '=', 'ec.comunidad_id')
            ->where(DB::raw('CAST(Escuela.Escuela as INT)'), $escuela->id)
            ->where('ec.cohorte', $semestre)
            ->select(
               'cc.nombre as comunidad',
               DB::raw('count(*) as cantidad')
            )
            ->groupBy('cc.nombre')
            ->orderBy('cantidad', 'desc')
            ->get();
         $datos = collect($datos);
      }

      return view('comunidades-campesinas::app.escuelas.distribucion-geografica', compact(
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
      $semestres = EstudianteComunidad::select('cohorte as Semestre')->distinct()->orderBy('cohorte', 'desc')->get();
      $semestre = $request->semestre ?? $semestres->last()->Semestre ?? config('settings.semestre');

      $datos = DB::connection('sqlsrv')->table('sga.estudiante_comunidad as ec')
         ->join('Alumno as a', 'a.id', '=', 'ec.alumno_id')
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
         ->where('ec.cohorte', $semestre)
         ->where('r.TipoAprobado', 'M')
         ->where('r.Semestre', '!=', config('settings.semestre'))
         ->select(
            'e.Descripcion as escuela',
            'ec.cohorte',
            'c.Numero as ciclo',
            DB::raw('AVG(r.Promedio) as ppa_promedio'),
            DB::raw('COUNT(DISTINCT r.Alumno) as cantidad_alumnos')
         )
         ->groupBy('e.Descripcion', 'ec.cohorte', 'c.Numero')
         ->orderBy('e.Descripcion')
         ->orderBy('c.Numero')
         ->get();

      $datos = collect($datos);

      return view('comunidades-campesinas::app.escuelas.rendimiento-promedio', compact(
         'datos',
         'escuelas',
         'semestres',
         'semestre'
      ));
   }

   public function alertasAcademicas(Request $request)
   {
      $escuelas = user()->escuelas->sortBy('nombre');
      $semestres = EstudianteComunidad::select('cohorte as Semestre')->distinct()->orderBy('cohorte', 'desc')->get();
      $semestre = $request->semestre ?? config('settings.semestre') ?? $semestres->first()->Semestre;
      $semestre = Semestre::where('Semestre', $semestre)->firstOrFail();

      $datos = collect(DB::connection('sqlsrv')->table('sga.estudiante_comunidad as ec')
         ->join('Alumno as a', 'a.id', '=', 'ec.alumno_id')
         ->join('Rendimiento as r', 'r.Alumno', '=', 'a.Alumno')
         ->join('Curso as cu', function ($join) {
            $join->on('cu.Escuela', '=', 'r.Escuela')
               ->on('cu.Curricula', '=', 'r.Curricula')
               ->on('cu.Curso', '=', 'r.Curso');
         })
         ->join('Escuela as e', 'e.Escuela', '=', 'r.Escuela')
         ->where('ec.cohorte', $semestre->Semestre)
         ->select(
            'e.Descripcion as escuela',
            'e.Abreviatura as abreviacion',
            'ec.cohorte',
            'r.Alumno',
            DB::raw('AVG(r.Promedio) as ppa'),
            DB::raw('SUM(cu.NumeroCreditos) as creditos'),
            DB::raw('MAX(CASE WHEN r.Semestre = \'' . $semestre->Semestre . '\' THEN 1 ELSE 0 END) as matriculado')
         )
         ->groupBy('e.Descripcion', 'e.Abreviatura', 'ec.cohorte', 'r.Alumno')
         ->get())
         ->groupBy('escuela')
         ->map(function ($grupo) {
            $escuela = $grupo->first()->escuela;
            $abreviacion = $grupo->first()->abreviacion;
            $cohorte = $grupo->first()->cohorte;
            $alertas = ['ppa' => 0, 'nomatricula' => 0, 'creditos' => 0];

            foreach ($grupo as $alumno) {
               if ($alumno->ppa < 11) $alertas['ppa']++;
               if (!$alumno->matriculado) $alertas['nomatricula']++;
               if ($alumno->creditos < 50) $alertas['creditos']++;
            }

            return (object)[
               'escuela' => $escuela,
               'abreviacion' => $abreviacion,
               'cohorte' => $cohorte,
               'ppa_bajo' => $alertas['ppa'],
               'sin_matricula' => $alertas['nomatricula'],
               'creditos_bajos' => $alertas['creditos'],
               'total' => array_sum($alertas)
            ];
         })->values();

      $datos = collect($datos);

      return view('comunidades-campesinas::app.escuelas.alertas-academicas', compact(
         'datos',
         'escuelas',
         'semestres',
         'semestre'
      ));
   }
}
