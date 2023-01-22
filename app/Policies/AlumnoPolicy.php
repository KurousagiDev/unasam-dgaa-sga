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

    public function ver_reportes_academicos($usuario, $alumno)
    {

        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela) && !user()->esConsultas();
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

    public function puede_matricularse($usuario, Alumno $alumno)
    {

        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela) && config('settings.matricula');
        }

        return $usuario->id == $alumno->id && config('settings.matricula');
    }

    public function puede_prematricularse($usuario, Alumno $alumno)
    {
        if (guard() == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela) && config('settings.prematricula');
        }

        return $usuario->id == $alumno->id && config('settings.prematricula');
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
            $permiso = $usuario == $alumno && $puede_ver_ficha;
        }
        if (guard() == 'admin') {
            $permiso = $usuario->escuelas->contains('id', (int)$alumno->Escuela) && $puede_ver_ficha;
        }

        if (!$permiso) {
            $razon = !is_null($estado) ? $estado->detalle_estado->descripcion : 'No tiene permiso para acceder a esta página';
            abort(403, utf8_encode($razon));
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

    public function before($user, $ability)
    {
        if ($user->administrador()) {
            return true;
        }
    }
}
