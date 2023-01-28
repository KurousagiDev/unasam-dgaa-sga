<?php

namespace App\Policies;

use App\DepartamentoAcademico;
use App\Escuela;
use Illuminate\Auth\Access\HandlesAuthorization;

class DepartamentoPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     *
     * @return void
     */
    public function __construct()
    {
        //D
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

    public function edit($usuario, $departamento, $guard = null)
    {
        if (is_null($guard)) {
            $guard = guard();
        }
        $departamento = DepartamentoAcademico::find($departamento);
        if ($guard === 'admin') {
            return $usuario->departamentos->contains('id', $departamento->id);
        }
        return false;
    }

    public function manage($usuario, $departamento, $guard = null)
    {
        $departamento = DepartamentoAcademico::find($departamento);

        if (is_null($guard)) {
            $guard = guard();
        }

        if ($guard === 'admin') {
            return $usuario->departamentos->contains('id', $departamento->id);
        }
        return false;
    }

    public function before($user, $ability)
    {
        if ($user->administrador_general()) {
            // return true;
        }
    }
}
