<?php

namespace App\Policies\PlanEstudios;

use App\Models\Sga\PlanEstudio;
use Illuminate\Auth\Access\HandlesAuthorization;

class PlanPolicy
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

    public function show($usuario, PlanEstudio $plan, $guard = null)
    {

        //return false;
        if (is_null($guard)) {
            $guard = guard();
        }
        if ($guard === 'admin') {
            return $usuario->escuelas->contains('id', $plan->escuela_id);
        }
        return false;
    }
    public function edit($usuario, PlanEstudio $plan, $guard = null)
    {
       // return false;
        if (is_null($guard)) {
            $guard = guard();
        }
        if ($guard === 'admin') {
            if($plan->id >= 30){
                return false;
            }
            return $usuario->escuelas->contains('id', $plan->escuela_id);
        }
        return false;
    }
    public function edit_old($usuario, PlanEstudio $plan, $guard = null)
    {
       // return false;
        if (is_null($guard)) {
            $guard = guard();
        }
        if ($guard === 'admin') {
            return $usuario->escuelas->contains('id', $plan->escuela_id);
        }
        return false;
    }

    public function update($usuario, PlanEstudio $plan, $guard = null)
    {
        //return false;
        if (is_null($guard)) {
            $guard = guard();
        }
        if ($guard === 'admin') {
            if($plan->id >= 30){
                return false;
            }
            return $usuario->escuelas->contains('id', $plan->escuela_id);
        }
        return false;
    }

    public function before($user, $ability)
    {
        if ($user->administrador_general()) {
            return true;
        }
    }
}
