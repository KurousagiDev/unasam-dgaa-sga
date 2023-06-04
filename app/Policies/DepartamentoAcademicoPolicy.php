<?php

namespace App\Policies;

use App\DepartamentoAcademico;
use Illuminate\Auth\Access\HandlesAuthorization;

class DepartamentoAcademicoPolicy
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

    public function cambiarDocenteEnCarga($usuario, $departamento)
    {
        if (guard() === 'admin') {
            if (user()->administrador()) {
                return true;
            }
        }
        return false;
    }

    public function manage($usuario, DepartamentoAcademico $departamento, $guard = null)
    {
        $guard = guard();
        if ($guard === 'admin') {
            return $usuario->departamentos->contains('id', $departamento->id);
        }
        return false;
    }

    public function verResumenSumillas($usuario, DepartamentoAcademico $departamento, $guard = null)
    {
        $guard = guard();
        if ($guard === 'admin') {
            return $usuario->departamentos->contains('id', $departamento->id);
        }
        if ($guard === 'docente') {
            return $usuario->DepartamentoAcademico == $departamento->id;
        }
        return false;
    }

    public function registrar_carga($usuario, DepartamentoAcademico $departamento, $semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = semestre_adelanto();
        }
        if ($usuario->esConsultas()) {
            return false;
        }

        $permitido = $semestre === semestre_adelanto();
      
        if (guard() === 'admin') {
            return $usuario->departamentos->contains('id', $departamento->id) && $permitido && $usuario->puede_llenar_carga;
        }

        return false;
    }


    public function before($user, $ability)
    {
        if (guard() === 'admin') {
            if ($user->administrador()) {
                return true;
            }
        }
        // return false;
    }
}
