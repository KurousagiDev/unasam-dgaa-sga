<?php

namespace Tramites\Policies;

use App\Escuela;
use Illuminate\Auth\Access\HandlesAuthorization;
use Tramites\Models\Academico;

class AcademicoPolicy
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

    public function puede_revisar_solicitudes($usuario, Academico $academico)
    {
       
        if ($academico->semestre_id !== config('settings.semestre')) {
            return abort(403, 'Es de otro semestre');
        }
        if (guard() === 'admin') {
            return $usuario->escuelas->contains('id', $academico->alumno->escuela->id);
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
