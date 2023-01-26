<?php

namespace App\Policies;

use App\Rendimiento;
use Illuminate\Auth\Access\HandlesAuthorization;

class RendimientoPolicy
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

    public function eliminar($usuario, Rendimiento $rendimiento)
    {
        $es_del_semestre = $rendimiento->Semestre === config('settings.semestre');

        if (guard() === 'admin') {
            return $usuario->escuelas->contains('escuela_id', $rendimiento->alumno->Escuela) && $rendimiento->eliminable;
        }
        if (guard() === 'alumno') {
            return $rendimiento->alumno->id === $usuario->id && $rendimiento->eliminable;
        }

        return false;
    }

    public function before($user, $ability)
    {
        if ($user->administrador()) {
            return true;
        }
    }
}
