<?php

namespace App\Policies;

use App\Escuela;
use Illuminate\Auth\Access\HandlesAuthorization;

class EscuelaPolicy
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

    public function manage($usuario, Escuela $escuela, $guard = null)
    {
        $guard = guard();
        if ($guard === 'admin') {
            return $usuario->escuelas->contains('id', $escuela->id);
        }
        return false;
    }

    public function validarMatriculas($usuario, Escuela $escuela, $guard = null)
    {
        $guard = guard();
        if ($guard === 'admin') {
            return $usuario->escuelas->contains('id', $escuela->id) && config('settings.vouchers');
        }
        return false;
    } public function validarVouchers($usuario, Escuela $escuela, $guard = null)
    {
        $guard = guard();
        return false;
    }

    public function before($user, $ability)
    {
        if ($user->administrador()) {
            return true;
        }
    }
}
