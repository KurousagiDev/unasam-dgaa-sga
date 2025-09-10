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
            $usuario_con_permiso = $usuario->esDirectorEscuela() || $usuario->administrador();
            return $usuario_con_permiso && $usuario->escuelas->contains('escuela_id', $rendimiento->alumno->Escuela) && $rendimiento->eliminable && $es_del_semestre;
        }
        if (guard() === 'alumno') {
            return $rendimiento->alumno->id === $usuario->id && $rendimiento->eliminable && $es_del_semestre;
        }

        return false;
    }

    public function retirar_en_riesgo($usuario, Rendimiento $rendimiento)
    {
        return $rendimiento->Vez >= 3;
    }

    public function before($user)
    {
        if ($user->administrador()) {
            return true;
        }
    }
}
