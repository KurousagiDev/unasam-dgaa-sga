<?php

namespace App\Policies\Calidad;

use App\Models\Calidad\Indicador;
use Illuminate\Auth\Access\HandlesAuthorization;

class IndicadorPolicy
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



    public function show($usuario, Indicador $indicador, $guard = null)
    {
        if (is_null($guard)) {
            $guard = guard();
        }

        if (user()->administrador()){
            return true;
        }
        if ($guard === 'admin') {
            return $usuario->procesos_calidad->contains('id', $indicador->proceso_id);
        }

        return false;
    }

    public function edit($usuario, Indicador $indicador, $guard = null)
    {
        if (is_null($guard)) {
            $guard = guard();
        }

        if (user()->administrador()){
            return true;
        }
        if ($guard === 'admin') {
            return $usuario->procesos_calidad->contains('id', $indicador->proceso_id);
        }

        return false;
    }
}
