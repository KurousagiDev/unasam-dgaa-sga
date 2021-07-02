<?php

namespace App\Policies;

use App\Alumno;
use App\Semestre;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Session;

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

    public function manage($usuario, Alumno $alumno, $guard = null)
    {

        if ($guard == 'admin') {
            return $usuario->escuelas->contains('escuela_id', $alumno->Escuela);
        }

        return $usuario == $alumno;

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
