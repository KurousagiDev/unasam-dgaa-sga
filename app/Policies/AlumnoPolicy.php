<?php

namespace App\Policies;

use App\Alumno;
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
            return $usuario->escuelas->contains('id', $alumno->Escuela);
        } else {
            return $usuario == $alumno;
        }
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
        if ($user->Nivelito == 8) {
            return true;
        }

    }
}
