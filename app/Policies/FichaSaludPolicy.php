<?php

namespace App\Policies;

use App\Escuela;
use App\Trabajador;
use Illuminate\Auth\Access\HandlesAuthorization;

class FichaSaludPolicy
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

    public function create($usuario, $ficha, $trabajador, $guard = null)
    {
        $guard = guard();
        if ($guard === 'docente') {
            return $usuario->id === $trabajador->id;
        }
        if ($guard === 'admin') {
            $permiso_general = $usuario->tienePermiso('ingresar_fichas_salud_todo');
            $permiso_por_departamento = $usuario->tienePermiso('ingresar_fichas_salud') && $usuario->departamentos->contains('id', $trabajador->DepartamentoAcademico);;
            return $permiso_por_departamento || $permiso_general;
        }
        return false;
    }

    public function edit($usuario, $ficha, $guard = null)
    {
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
    }
}
