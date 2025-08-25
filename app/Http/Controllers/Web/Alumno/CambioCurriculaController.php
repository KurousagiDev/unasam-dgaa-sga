<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\Curricula;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

class CambioCurriculaController extends Controller
{

    /**
     * Muestra la vista para ver la convalidación obligatoria que se fuerza a los estudiantes que no han llegado a cumplir
     * con el mínimo de ciclos establecidos en su curricula actual durante una actualizaciún curricular.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function convalidacionObligatoria(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'manage', $alumno);
        
        $semestre = $this->inicializarSemestre($request);
        $datos = collect(DB::connection('sqlsrv')->select("EXEC sga.kw_alumno_promedio_semestre_anterior ?, ?", [
            $alumno->alumno, $semestre
        ]))->first();
        
         // Verifica si la curricula nueva existe
         $curricula_nueva = Curricula::where('Escuela', $alumno->Escuela)
         ->where('grupo', config('settings.convalidacion_curricula_grupo_hasta'))
         ->where('Vigente', true)
         ->first();

        return view('app.alumno.convalidacion.obligatoria', compact('semestre', 'alumno', 'datos', 'curricula_nueva'));
    }

    /**
     * Almacena el cambio de curricula obligatorio.
     *
     * @param Alumno $alumno
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function convalidacionObligatoriaStore(Alumno $alumno, Request $request)
    {   
        $this->authorizeForUser(user(), 'manage', $alumno);
        
         // Verifica si el grupo de la curricula desde la cual convalidamos es la misma que la curricula actual del alumno
         $curricula_actual = Curricula::where('Escuela', $alumno->Escuela)
         ->where('grupo', config('settings.convalidacion_curricula_grupo_desde'))
         ->where('Curricula', $alumno->Curricula)
         ->first();

         // Verifica si la curricula nueva existe
         $curricula_nueva = Curricula::where('Escuela', $alumno->Escuela)
         ->where('grupo', config('settings.convalidacion_curricula_grupo_hasta'))
         ->where('Vigente', true)
         ->first();

        $alumno->Curricula = $curricula_nueva->Curricula;
        $alumno->save();

        // Si el alumno tiene los créditos necesarios, se cambia la curricula
        DB::connection('sqlsrv')->insert('EXEC spIT_CAConvalidarEquivalenciaGrupo ?, ?, ?', [
            $alumno->alumno, 
            $alumno->Escuela, 
            $curricula_nueva->Curricula
        ]);

        DB::connection('sqlsrv')->table('audit.alumno_cambios_curricula')->insert([
            'alumno_id' => $alumno->alumno,
            'curricula_original' => $curricula_actual->Curricula,
            'curricula_nueva' => $curricula_nueva->Curricula,
            'escuela' => $alumno->Escuela,
            'usuario_id' => user()->getId(),
            'usuario_type' => get_class(user()),
            'ip' => $request->ip(),
            'device' => $request->cookie('laravel_device_new') ?: 'Not set',
        ]);

        if (config('settings.prematricula')){
            return redirect()->route('alumno.prematricula.create', $alumno);
        }
        if (config('settings.matricula')){
            return redirect()->route('alumno.matricula.create', $alumno);
        }

        return redirect()->route('alumno.show', $alumno);
    }
}
