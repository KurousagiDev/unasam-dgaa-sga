<?php

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;

class DocentePolicy
{
    use HandlesAuthorization;

    /**
     * DocentePolicy constructor.
     */
    public function __construct()
    {

    }

    public function view($usuario, Docente $docente)
    {
        if (guard() == 'admin') {
            return $usuario->departamentos->contains('id', $docente->departamento_academico);
        }

        return $usuario->Dni == $docente->dni;
    }

    public function before($user, $ability)
    {
        return $user->administrador();
    }
}
