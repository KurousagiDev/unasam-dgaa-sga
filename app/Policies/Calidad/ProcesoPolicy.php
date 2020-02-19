<?php

namespace App\Policies\Calidad;

use App\Models\Calidad\Proceso;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProcesoPolicy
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

    public function edit($usuario, Proceso $proceso, $guard = null)
    {
        if (is_null($guard)) {
            $guard = guard();
        }
        if (user()->administrador()){
            return true;
        }
        if ($guard === 'admin') {
            return $usuario->procesos_calidad->contains('id', $proceso->id);
        }

        return false;
    }
}
