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

        return true;
        if (guard() == 'admin') {
            return true;
        }

        return $usuario->Dni == $docente->dni;
    }
}
