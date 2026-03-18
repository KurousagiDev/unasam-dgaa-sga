<?php

namespace App\Policies;

use App\Escuela;
use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Symfony\Component\HttpFoundation\Response;

class EscuelaPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public function viewAll($usuario, $model, $guard = null)
    {
        if (is_null($guard)) {
            $guard = guard();
        }
        if ($guard === 'admin') {
            return true;
        }
        return false;
    }

    public function manage($usuario, Escuela $escuela, $guard = null)
    {
        $guard = guard();
        if ($guard === 'admin') {
            return $usuario->escuelas->contains('id', $escuela->id);
        }
        return false;
    }

    public function ver_egresados($usuario, Escuela $escuela, $guard = null)
    {
        $guard = guard();
        if ($guard === 'admin') {
            return $usuario->escuelas->contains('id', $escuela->id);
        }
        return false;
    }

    public function validarMatriculas($usuario, Escuela $escuela)
    {
        if (guard() === 'admin') {
            return $usuario->escuelas->contains('id', $escuela->id) && config('settings.validacion_matricula');
        }
        return false;
    }
    public function validarVouchers($usuario, Escuela $escuela, $guard = null)
    {
        $guard = guard();
        return false;
    }

    public function puedeRegistrarCriticosVirtuales($usuario, Escuela $escuela)
    {
        $guard = guard();
        if ($guard === 'admin') {
            return $usuario->escuelas->contains('id', $escuela->id) && config('settings.criticos_virtuales');
        }
        return false;
    }


    public function puede_realizar_retiro_materias($usuario, Escuela $escuela, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }

        if ($semestre !== config('settings.semestre')) {
            return abort(403, 'Es de otro semestre');
        }

        if (guard() === 'admin') {
            $usuario_con_permiso = $usuario->esDirectorEscuela() || $usuario->administrador();
            return $usuario->escuelas->contains('id', $escuela->id) && config('settings.retiro_materias') && $usuario_con_permiso;
        }

        return false;
    }


    public function puede_realizar_retiro_materias_tramite($usuario, Escuela $escuela, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }

        if ($semestre !== config('settings.semestre')) {
            return abort(403, 'Es de otro semestre');
        }

        return $usuario->id == 190;
    }


    public function puede_aprobar_retiro_semestres($usuario, Escuela $escuela, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }

        if ($semestre !== config('settings.semestre')) {
            return abort(403, 'Es de otro semestre');
        }

        return $usuario->id == 190;
    }


    public function puede_ver_solicitudes_tramite($usuario, Escuela $escuela, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }
        if ($semestre !== config('settings.semestre')) {
            return abort(403, 'Es de otro semestre');
        }
        if (guard() === 'admin') {
            return $usuario->escuelas->contains('id', $escuela->id);
        }
        return false;
    }
    public function puede_realizar_retiro_semestres($usuario, Escuela $escuela, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }
        if ($semestre !== config('settings.semestre')) {
            return abort(403, 'Es de otro semestre');
        }
        if (guard() === 'admin') {
            return $usuario->escuelas->contains('id', $escuela->id);
        }
        return false;
    }
    public function puede_revisar_solicitudes_academicas($usuario, Escuela $escuela, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }
        if ($semestre !== config('settings.semestre')) {
            return abort(403, 'Es de otro semestre');
        }
        if (guard() === 'admin') {
            return $usuario->escuelas->contains('id', $escuela->id);
        }
        return false;
    }
    public function marcar_cursos_virtuales($usuario, Escuela $escuela, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }
        if ($semestre !== semestre_actual() && $semestre !== semestre_adelanto()) {
            return abort(403, 'Es de otro semestre');
        }
        if (guard() === 'admin') {
            return $usuario->escuelas->contains('id', $escuela->id) && config('settings.cursos_virtuales');
        }
        return false;
    }
    public function ver_cursos_virtuales($usuario, Escuela $escuela, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }
        if ($semestre !== config('settings.semestre')) {
            return abort(403, 'Es de otro semestre');
        }
        if (guard() === 'admin') {
            return $usuario->escuelas->contains('id', $escuela->id);
        }
        return false;
    }


    public function solicitar_curso_semestre(User $usuario, Escuela $escuela, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }
        if ($semestre !== semestre_actual() && $semestre !== semestre_adelanto()) {
            return false;
        }
        if (guard() === 'admin') {
            $no_validado = $escuela->validaciones_curso_semestre()->where('semestre_id', $semestre)->get()->isEmpty();
            return $usuario->escuelas->contains('id', $escuela->id) && config('settings.curso_semestre') && $no_validado;
        }
        return false;
    }

    public function solicitar_requerimiento_materia(User $usuario, Escuela $escuela, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }
        if ($semestre !== semestre_actual() && $semestre !== semestre_adelanto()) {
            return false;
        }
        if (user()->id == 97) {
            return false;
        }
        if (guard() === 'admin') {
            return $usuario->escuelas->contains('id', $escuela->id) && config('settings.requerimiento_materia');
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
