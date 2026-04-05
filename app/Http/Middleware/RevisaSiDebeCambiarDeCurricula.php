<?php

namespace App\Http\Middleware;

use App\Curricula;
use Illuminate\Support\Facades\DB;
use Closure;

class RevisaSiDebeCambiarDeCurricula
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {  
        if (!in_array(guard(), ['admin', 'alumno'])){
            return $next($request);
        }
        if (!config('settings.convalidacion_forzar_proceso')){
            return $next($request);
        }
        $alumno = guard() == 'alumno' ? user() : $request->route('alumno');

        if ($alumno->no_convalidar){
            return $next($request);
        }

        // Verifica si el grupo de la curricula desde la cual convalidamos es la misma que la curricula actual del alumno
        $curricula_actual = Curricula::where('Escuela', $alumno->Escuela)
        ->where('grupo', config('settings.convalidacion_curricula_grupo_desde'))
        ->where('Curricula', $alumno->Curricula)
        ->first();

        if (!$curricula_actual){
            return $next($request);
        }

        // Verifica si la curricula nueva existe
        $curricula_nueva = Curricula::where('Escuela', $alumno->Escuela)
        ->where('grupo', config('settings.convalidacion_curricula_grupo_hasta'))
        ->where('Vigente', true)
        ->first();

        if (!$curricula_nueva){
            return $next($request);
        }

        if ($alumno->Curricula == $curricula_nueva->Curricula){
            return $next($request);
        }

        // Verifica si existe un registro de créditos necesarios para cambiar de curricula
        $creditos_necesarios = DB::connection('sqlsrv')->table('sga.convalidacion_obligatoria_creditos')
        ->where('escuela_id', (int)$alumno->Escuela)
        ->where('semestre', config('settings.convalidacion_semestre'))
        ->first();
        
        if (!$creditos_necesarios){
            return $next($request);
        }

        // Verifica si el alumno tiene los créditos necesarios para cambiar de curricula
        $datos = collect(DB::connection('sqlsrv')->select("EXEC sga.kw_alumno_promedio_semestre_anterior ?, ?", [
            $alumno->alumno, config('settings.semestre')
        ]))->first();
            
        if ($datos->obligatorios_aprobados + $datos->electivos_aprobados < $creditos_necesarios->creditos_maximos){
            return redirect()->route('alumno.convalidacion.obligatoria', $alumno);
        }
        return $next($request);
    }
}
