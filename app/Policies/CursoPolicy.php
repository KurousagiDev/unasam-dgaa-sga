<?php

namespace App\Policies;

use App\Curso;
use Illuminate\Auth\Access\HandlesAuthorization;

class CursoPolicy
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


    public function verObservacionesSumillas($usuario, Curso $curso, $guard = null)
    {
        if (is_null($guard)) {
            $guard = guard();
        }
        if ($guard === 'admin') {
           return $usuario->departamentos->contains('id', $curso->DepartamentoAcademico);
        }
        return false;
    }

    public function hacerObservacionesSumillas($usuario, Curso $curso, $guard = null)
    {
        if (is_null($guard)) {
            $guard = guard();
        }
        if ($guard === 'admin') {
           return $usuario->departamentos->contains('id', $curso->DepartamentoAcademico);
        }
        if ($guard === 'docente') {
           return $usuario->DepartamentoAcademico === $curso->DepartamentoAcademico;
        }
        return false;
    }

    public function before($user, $ability, $guard = null)
    {
        if (is_null($guard)) {
            $guard = guard();
        }
        if ($guard === 'admin') {
            if ($user->administrador_general()) {
                return true;
            }
        }
      // return false;
    }

}
