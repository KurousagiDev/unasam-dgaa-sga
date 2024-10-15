<?php

namespace Tramites\Policies;

use App\Escuela;
use Illuminate\Auth\Access\HandlesAuthorization;
use Tramites\Models\Solicitud;

class SolicitudPolicy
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

    public function puede_revisar_solicitudes($usuario, Solicitud $solicitud)
    {
       
        if ($solicitud->semestre_id !== config('settings.semestre')) {
            return abort(403, 'Es de otro semestre');
        }
        if (guard() === 'admin') {
            return $usuario->escuelas->contains('id', $solicitud->alumno->escuela->id);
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
