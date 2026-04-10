<?php

/**
 * Esta clase se encarga de diagnosticar y corregir la asistencia de los docentes
 * 
 * PHP Version 5.6
 */

namespace App\Http\Controllers\Inasistencia;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Models\Asistencia\Sesiones;
use App\Trabajador;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DB;
use App\Http\Controllers\Controller;
use PDF;


class StatusController extends Controller
{

    public $fecha_inicio = '2026-04-06';
    public function index(Trabajador $trabajador)
    {
        $semestre = $this->inicializarSemestre();

        $sesiones_simuladas = DB::connection('sqlsrv')->select("EXEC asistencia.usako_status_simula_programacion_sesiones_por_docente ?, ?, ?", [
            $this->fecha_inicio,
            $semestre,
            $trabajador->Trabajador
        ]);
        $sesiones_simuladas = $this->convierteConsultaAObjeto($sesiones_simuladas);

        $sesiones_reales = DB::connection('sqlsrv')->select("EXEC asistencia.usako_status_actual_programacion_sesiones_por_docente ?, ?", [
            $semestre,
            $trabajador->Trabajador
        ]);
        $sesiones_reales = $this->convierteConsultaAObjeto($sesiones_reales);

        $fecha_inicial = $this->fecha_inicio;

        $sesiones_simuladas->map(function ($sesion) use ($sesiones_reales) {
            $sesion->sesion_real = $sesiones_reales->where('curso_programado_id', $sesion->curso_programado_id)
                ->where('curso_programado_type', $sesion->curso_programado_type)
             //   ->where('fecha_inicio', $sesion->fecha_inicio)
             //   ->where('fecha_fin', $sesion->fecha_fin)
                ->where('numero_sesion', $sesion->numero_sesion)
                ->first();
            $sesion->sesion_aproximada = $sesiones_reales->where('curso_programado_id', $sesion->curso_programado_id)
                ->where('curso_programado_type', $sesion->curso_programado_type)
                ->where('numero_sesion', $sesion->numero_sesion)
                ->first();
            $sesion->dia_nombre = utf8_decode(ucfirst(Carbon::parse($sesion->fecha_inicio)->formatLocalized('%A')));
            $sesion->fecha_inicio_hora = Carbon::parse($sesion->fecha_inicio)->format('h:i a');
            $sesion->fecha_fin_hora = Carbon::parse($sesion->fecha_fin)->format('h:i a');
            if ($sesion->sesion_real) {
                $sesion->sesion_real->dia_nombre = utf8_decode(ucfirst(Carbon::parse($sesion->sesion_real->fecha_inicio)->formatLocalized('%A')));
                $sesion->sesion_real->fecha_inicio_hora = Carbon::parse($sesion->sesion_real->fecha_inicio)->format('h:i a');
                $sesion->sesion_real->fecha_fin_hora = Carbon::parse($sesion->sesion_real->fecha_fin)->format('h:i a');
            }
            if ($sesion->sesion_aproximada) {
                $sesion->sesion_aproximada->dia_nombre = utf8_decode(ucfirst(Carbon::parse($sesion->sesion_aproximada->fecha_inicio)->formatLocalized('%A')));
                $sesion->sesion_aproximada->fecha_inicio_hora = Carbon::parse($sesion->sesion_aproximada->fecha_inicio)->format('h:i a');
                $sesion->sesion_aproximada->fecha_fin_hora = Carbon::parse($sesion->sesion_aproximada->fecha_fin)->format('h:i a');
            }
            $sesion->loading = false;
            $sesion->loaded = false;
            return $sesion;
        });
        // Ids de las sesiones reales que no se encuentran en las simuladas
        $sesiones_reales_programadas = $sesiones_simuladas->pluck('sesion_real.id')->values();
        $sesiones_reales_no_programadas = $sesiones_reales->filter(function ($sesion) use ($sesiones_reales_programadas) {
            return !$sesiones_reales_programadas->contains($sesion->id);
        });

        $sesiones_aproximadas_programadas = $sesiones_simuladas->pluck('sesion_aproximada.id')->values();
        $sesiones_aproximadas_no_programadas = $sesiones_reales->filter(function ($sesion) use ($sesiones_aproximadas_programadas) {
            return !$sesiones_aproximadas_programadas->contains($sesion->id);
        });

        return view('asistencia.docente.status.index', compact('trabajador', 'sesiones_simuladas', 'fecha_inicial', 'sesiones_reales_no_programadas', 'sesiones_aproximadas_no_programadas'));
    }

    public function show($carga, Request $request)
    {
        $type = $request->get('type');
        $sesion = $request->get('sesion');
        
        if($type == "App\CursoProgramadoGrupo"){
            $carga = CursoProgramadoGrupo::find($carga);

            $sesiones_simuladas = DB::connection('sqlsrv')->select("EXEC asistencia.usako_status_programa_programacion_sesiones_por_carga ?, ?, ?, ?, ?, ?", [
                $this->fecha_inicio,
                $carga->Semestre,
                $carga->Trabajador,
                $type,
                $carga->CursoProgramadoGrupo,
                $sesion
            ]);
        }
         
        if($type == "App\CursoProgramado"){
            $carga = CursoProgramado::find($carga);

            $sesiones_simuladas = DB::connection('sqlsrv')->select("EXEC asistencia.usako_status_programa_programacion_sesiones_por_carga ?, ?, ?, ?, ?, ?", [
                $this->fecha_inicio,
                $carga->Semestre,
                $carga->TrabajadorTeoria,
                $type,
                $carga->CursoProgramado,
                $sesion
            ]);
        }
        

        return compact('sesiones');
    }
    public function destroy($sesion)
    {
        $sesion = Sesiones::find($sesion);
        $sesion->delete();
        return response()->json(['message' => 'Sesión real eliminada correctamente']);
    }
}
