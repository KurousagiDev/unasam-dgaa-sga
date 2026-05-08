<?php

namespace App\Policies;

use App\Alumno;
use App\Semestre;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Session;
use DB;

class AlumnoPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     *
     */
    public function __construct()
    {
        //
    }

    public function manage($usuario, $alumno)
    {

        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela);
        }
        if (guard() == 'docente') {
            return false;
        }

        return $usuario->id == $alumno->id;
    }
    public function manageAsAdmin($usuario, $alumno)
    {

        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela);
        }
        return false;
    }

    public function ver_reportes($usuario, $alumno)
    {
        return $this->ver_reportes_academicos($usuario, $alumno) || $this->ver_reportes_generales($usuario, $alumno);
    }

    public function ver_reportes_academicos($usuario, $alumno)
    {
        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela) /*&& !user()->esConsultas()*/;
        }
        if (guard() == 'docente') {
            return false;
        }

        return $usuario->id == $alumno->id;
    }

    public function ver_reportes_generales($usuario, $alumno)
    {
        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela);
        }
        if (guard() == 'docente') {
            return false;
        }

        return $usuario->id == $alumno->id;
    }

    public function actualizar_datos($usuario, $alumno)
    {
        if (guard() == 'alumno') {
            return $usuario->id == $alumno->id;
        }

        return false;
    }

    public function modificar_password($usuario, $alumno)
    {
        if (guard() == 'alumno') {
            return $usuario->id == $alumno->id;
        }

        return false;
    }
    /** 
     * Procesos
     *  
     */


    public function matricular($usuario, Alumno $alumno, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }
        // TEMPORAL_MATRICULA_ESPECIAL: bypass temporal para alumnos objetivo.
        if (
            (string) $alumno->Escuela === '37' &&
            (string) $alumno->Curricula === '01' &&
            \Illuminate\Support\Str::startsWith((string) $alumno->alumno, '251.') &&
            (string) $semestre === (string) config('settings.semestre')
        ) {
            if (guard() == 'alumno') {
                return $usuario->id == $alumno->id;
            }
            return true;
        }
        if ($usuario->esConsultas()) {
            return false;
        }
        $permitido = $semestre === config('settings.semestre');
        //Proceso
        $proceso = $alumno->escuela->procesos()->wherePivot('permitido', true)->wherePivot('semestre_id', $semestre)
            ->wherePivot('proceso_id', config('settings.proceso_matricula_id'))->first();

        $permitido = $permitido &&  (!!$proceso && $proceso->pivot->permitido);
        // Horario
        $horario = $alumno->escuela->horarios()->where('semestre', $semestre)->where('validado', true)->first();
        $permitido = $permitido &&  (!!$horario && $horario->validado);

        //Estado
        $estado = $alumno->estado()->where('semestre', $semestre)->first();
        $permitido = $permitido &&  (!!$estado && $estado->puede_matricularse);

        if (guard() == 'admin') {
            $usuario_con_permiso = $usuario->esDirectorEscuela() || $usuario->administrador();

            return $usuario_con_permiso && $usuario->escuelas->contains('escuela_id', $alumno->Escuela) && $permitido && (config('settings.matricula') || config('settings.matricula_extemporanea'));
        }
        if (guard() == 'docente') {
            return false;
        }
        return $usuario->id == $alumno->id && (config('settings.matricula') && !config('settings.matricula_extemporanea')) && $permitido;
    }



    public function prematricular($usuario, Alumno $alumno, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }
        if ($usuario->esConsultas()) {
            return false;
        }

        $permitido = $semestre === config('settings.semestre');
        //Estado
        $estado = $alumno->estado()->where('semestre', $semestre)->first();
        $permitido = $permitido &&  (!!$estado && $estado->puede_matricularse);


        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela) && config('settings.prematricula');
        }

        if (guard() == 'alumno') {
            return $usuario->id == $alumno->id && config('settings.prematricula') && $permitido;
        }
        return false;
    }

    public function validarMatricula($usuario, Alumno $alumno, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }

        if ($semestre !== config('settings.semestre')) {
            return abort(403, 'Es de otro semestre');
        }

        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela) && config('settings.validacion_matricula');
        }

        return false;
    }

    public function ver_todos_cursos_en_matricula($usuario, Alumno $alumno)
    {
        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela);
        }

        return $usuario->id == $alumno->id && guard() !== 'docente';
    }
    public function matricular_sin_restricciones($usuario, Alumno $alumno)
    {
        return false;
    }
    public function ver_matriculas_eliminadas($usuario, Alumno $alumno)
    {
        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela);
        }
        if (guard() == 'alumno') {
            return $usuario->id == $alumno->id;
        }
        return false;
    }
    public function ver_usuario_eliminador_matriculas($usuario, Alumno $alumno)
    {
        return false;
    }

    /** Subir recibos */


    public function puede_registrar_recibos($usuario, Alumno $alumno)
    {
        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela) && config('settings.subir_vouchers');
        }

        return $usuario->id == $alumno->id && config('settings.subir_vouchers');
    }

    public function puede_seleccionar_recibos($usuario, Alumno $alumno)
    {
        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela) && config('settings.prematricula');
        }

        return $usuario->id == $alumno->id && config('settings.prematricula');
    }

    /** Evaluacion académica */


    public function puede_llenar_evaluacion_academica($usuario, Alumno $alumno)
    {
        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela) && config('settings.evaluacion_academica');
        }

        return $usuario->id == $alumno->id && config('settings.evaluacion_academica');
    }

    /** Reportes */

    public function verFichaMatricula($usuario, Alumno $alumno, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }

        $estado = $alumno->estado()->where('semestre', $semestre)->first();
        $tiene_estado = !!$estado;
        $puede_ver_ficha = $semestre > config('settings.semestre_inicial_kpis_id') ? (($estado && $estado->puede_matricularse) || !$tiene_estado) : true;
        if (guard() === 'alumno') {
            $permiso = $usuario->id == $alumno->id && $puede_ver_ficha;
            
            if ($alumno->es_ingresante){
                $permiso = $usuario->id == $alumno->id;
            }
        }
        if (guard() == 'admin') {
            $permiso = $usuario->escuelas->contains('id', (int)$alumno->Escuela) /*&& $puede_ver_ficha*/;

            
            if ($alumno->es_ingresante){
                $permiso = $usuario->escuelas->contains('id', (int)$alumno->Escuela);
            }

        }

        if (!$permiso) {
            $razon = !is_null($estado) ? $estado->detalle_estado->descripcion : 'No tiene permiso para acceder a esta página. (1)';
            abort(403, encode($razon));
        }
        return true;
    }

    public function verFicha($usuario, Alumno $alumno, $guard = null)
    {
        if ($guard == 'admin' && user()->roles->contains('id', '1')) {
            return true;
        } else {
            return $usuario == $alumno;
        }
    }

    /**
     *  TRAMITES
     * @param mixed $usuario
     * @param \App\Alumno $alumno
     * @param mixed $semestre
     * @return mixed
     */
    public function puede_solicitar_retiro_materias($usuario, Alumno $alumno, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }
        if ($semestre !== config('settings.semestre')) {
            return abort(403, 'Es de otro semestre');
        }
        return $usuario->id == 190;
    }


    public function puede_ver_retiro_materias($usuario, Alumno $alumno, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }
        return $usuario->id == 190;
    }

    public function puede_solicitar_retiro_semestre($usuario, Alumno $alumno, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }
        if ($semestre !== config('settings.semestre')) {
            return abort(403, 'Es de otro semestre');
        }
        return $usuario->id == 190;
    }

    public function puede_ver_retiro_semestre($usuario, Alumno $alumno)
    {

        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela);
        }

        return $usuario->id == 190;
    }

    public function puede_aprobar_retiro_materias($usuario, Alumno $alumno, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }
        if ($semestre !== config('settings.semestre')) {
            return abort(403, 'Es de otro semestre');
        }
        
        return $usuario->id == 190;
        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela);
        }
        return false;
    }

    public function before($user)
    {
        if ($user->administrador()) {
            return true;
        }
    }
}
