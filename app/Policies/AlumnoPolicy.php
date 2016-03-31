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
            return $usuario->Escuela == $alumno->Escuela;
        } else {
            return $usuario == $alumno;
        }

    }

    public function before($user, $ability = 'manage')
    {
        if ($user->Nivelito == 8) {
            return true;
        }

    }
}
